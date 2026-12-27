<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ApplianceSeeder extends Seeder
{
    use CategorySeederTrait;

    public function run()
    {
        $this->seedCategory([
            'name' => 'Бытовая техника',
            'name_en' => 'Appliance',
            'code' => 'appliances',
            'description' => 'Раздел с бытовой техникой',
            'description_en' => 'Section with appliance',
            'image' => 'categories/appliance.jpg',
            'products' => [
                [
                    'name' => 'Кофемашина De\'Longhi Magnifica S',
                    'name_en' => 'Coffee machine DeLonghi',
                    'code' => 'delongi',
                    'description' => 'Автоматическая зерновая кофемашина со встроенной кофемолкой и ручным капучинатором.',
                    'description_en' => 'Automatic bean-to-cup coffee machine with built-in grinder and manual cappuccino system.',
                    'image' => 'products/delongi.jpg',
                    'hit' => 1,
                    'recommend' => 1,
                    'new' => 0,
                    'skus' => [
                        ['price' => 39990, 'count' => 8, 'options' => ['Цвет' => 'Черный']],
                    ],
                ],
                [
                    'name' => 'Холодильник Haier C2F636CWRG',
                    'name_en' => 'Refrigerator Haier',
                    'code' => 'haier',
                    'description' => 'Двухкамерный холодильник с системой Total No Frost и зоной свежести для овощей и фруктов.',
                    'description_en' => 'Two-chamber refrigerator with Total No Frost system and freshness zone.',
                    'image' => 'products/haier.jpg',
                    'hit' => 0,
                    'recommend' => 1,
                    'new' => 1,
                    'skus' => [
                        ['price' => 54990, 'count' => 6, 'options' => ['Цвет' => 'Серебристый']],
                    ],
                ],
                [
                    'name' => 'Блендер Moulinex LM420110',
                    'name_en' => 'Blender Moulinex',
                    'code' => 'moulinex',
                    'description' => 'Стационарный блендер мощностью 600 Вт с вместительной чашей на 2 литра.',
                    'description_en' => 'Countertop blender 600W with spacious 2-liter jug.',
                    'image' => 'products/moulinex.jpg',
                    'hit' => 0,
                    'recommend' => 0,
                    'new' => 0,
                    'skus' => [
                        ['price' => 4990, 'count' => 22, 'options' => ['Цвет' => 'Белый']],
                    ],
                ],
                [
                    'name' => 'Мясорубка Bosch MFW67440',
                    'name_en' => 'Food processor Bosch',
                    'code' => 'bosch',
                    'description' => 'Высокопроизводительная электрическая мясорубка с функцией реверса и насадками для шинковки.',
                    'description_en' => 'High-performance electric meat grinder with reverse function and shredding attachments.',
                    'image' => 'products/bosch.jpg',
                    'hit' => 1,
                    'recommend' => 0,
                    'new' => 0,
                    'skus' => [
                        ['price' => 8990, 'count' => 16, 'options' => ['Цвет' => 'Черный']],
                    ],
                ],
            ],
        ]);
    }
}
