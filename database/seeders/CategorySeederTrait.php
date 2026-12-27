<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

trait CategorySeederTrait
{
    protected function seedCategory(array $categoryData)
    {
        $now = Carbon::now();
        $products = $categoryData['products'];
        unset($categoryData['products']);

        $categoryData['created_at'] = $now;
        $categoryData['updated_at'] = $now;
        $categoryId = DB::table('categories')->insertGetId($categoryData);

        // Загружаем справочник свойств и опций из БД по именам
        $propertiesMap = DB::table('properties')->pluck('id', 'name')->toArray();
        $optionsMap = [];
        foreach (DB::table('property_options')->get() as $opt) {
            $optionsMap[$opt->property_id][$opt->name] = $opt->id;
        }

        foreach ($products as $product) {
            $skus = $product['skus'];
            unset($product['skus']);

            $product['category_id'] = $categoryId;
            $product['hit'] = $product['hit'] ?? 0;
            $product['recommend'] = $product['recommend'] ?? 0;
            $product['new'] = $product['new'] ?? 0;
            $product['created_at'] = $now;
            $product['updated_at'] = $now;

            $productId = DB::table('products')->insertGetId($product);

            // Собираем уникальные свойства товара (например, Цвет и Память) и привязываем к товару
            $usedPropertyIds = [];
            foreach ($skus as $sku) {
                if (!empty($sku['options'])) {
                    foreach ($sku['options'] as $propName => $optName) {
                        if (isset($propertiesMap[$propName])) {
                            $usedPropertyIds[$propertiesMap[$propName]] = true;
                        }
                    }
                }
            }

            foreach (array_keys($usedPropertyIds) as $propId) {
                DB::table('property_product')->insert([
                    'product_id' => $productId,
                    'property_id' => $propId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            // Создаем вариации (SKU) с точными ценами, остатками и опциями
            foreach ($skus as $sku) {
                $skuId = DB::table('skus')->insertGetId([
                    'product_id' => $productId,
                    'price' => $sku['price'],
                    'count' => $sku['count'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                if (!empty($sku['options'])) {
                    foreach ($sku['options'] as $propName => $optName) {
                        $propId = $propertiesMap[$propName] ?? null;
                        $optId = $optionsMap[$propId][$optName] ?? null;

                        if ($optId) {
                            DB::table('sku_property_option')->insert([
                                'sku_id' => $skuId,
                                'property_option_id' => $optId,
                                'created_at' => $now,
                                'updated_at' => $now,
                            ]);
                        }
                    }
                }
            }
        }
    }
}
