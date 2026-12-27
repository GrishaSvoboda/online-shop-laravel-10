<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PropertySeeder extends Seeder
{
    public function run()
    {
        $now = Carbon::now();

        $properties = [
            [
                'name' => 'Цвет',
                'name_en' => 'Color',
                'options' => [
                    ['name' => 'Белый', 'name_en' => 'White'],
                    ['name' => 'Черный', 'name_en' => 'Black'],
                    ['name' => 'Серебристый', 'name_en' => 'Silver'],
                    ['name' => 'Золотой', 'name_en' => 'Gold'],
                    ['name' => 'Красный', 'name_en' => 'Red'],
                    ['name' => 'Синий', 'name_en' => 'Blue'],
                ],
            ],
            [
                'name' => 'Внутренняя память',
                'name_en' => 'Memory',
                'options' => [
                    ['name' => '16гб', 'name_en' => '16gb'],
                    ['name' => '32гб', 'name_en' => '32gb'],
                    ['name' => '64гб', 'name_en' => '64gb'],
                    ['name' => '128гб', 'name_en' => '128gb'],
                    ['name' => '256гб', 'name_en' => '256gb'],
                ],
            ],
        ];

        foreach ($properties as $property) {
            $options = $property['options'];
            unset($property['options']);

            $property['created_at'] = $now;
            $property['updated_at'] = $now;
            $propertyId = DB::table('properties')->insertGetId($property);

            foreach ($options as $option) {
                $option['property_id'] = $propertyId;
                $option['created_at'] = $now;
                $option['updated_at'] = $now;
                DB::table('property_options')->insert($option);
            }
        }
    }
}
