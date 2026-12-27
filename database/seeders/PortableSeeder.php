<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class PortableSeeder extends Seeder
{
    use CategorySeederTrait;

    public function run()
    {
        $this->seedCategory([
            'name' => 'Портативная техника',
            'name_en' => 'Portable',
            'code' => 'portable',
            'description' => 'Раздел с портативной техникой.',
            'description_en' => 'Section with portables.',
            'image' => 'categories/portable.jpg',
            'products' => [
                [
                    'name' => 'Наушники Beats Solo3',
                    'name_en' => 'Headphones Beats Solo3',
                    'code' => 'beats_audio',
                    'description' => 'Беспроводные накладные наушники с фирменным звучанием и автономностью до 40 часов.',
                    'description_en' => 'Wireless on-ear headphones with signature sound and up to 40 hours of battery life.',
                    'image' => 'products/beats.jpg',
                    'hit' => 1,
                    'recommend' => 1,
                    'new' => 0,
                    'skus' => [
                        ['price' => 15990, 'count' => 14, 'options' => ['Цвет' => 'Черный']],
                    ],
                ],
                [
                    'name' => 'Камера GoPro HERO7',
                    'name_en' => 'Camera GoPro HERO7',
                    'code' => 'gopro',
                    'description' => 'Экшн-камера со стабилизацией HyperSmooth и водонепроницаемым корпусом до 10 метров.',
                    'description_en' => 'Action camera with HyperSmooth stabilization and waterproof body up to 10m.',
                    'image' => 'products/gopro.jpg',
                    'hit' => 0,
                    'recommend' => 1,
                    'new' => 1,
                    'skus' => [
                        ['price' => 27990, 'count' => 11, 'options' => ['Цвет' => 'Черный']],
                    ],
                ],
                [
                    'name' => 'Камера Panasonic HC-V770',
                    'name_en' => 'Camera Panasonic HC-V770',
                    'code' => 'panasonic_hc-v770',
                    'description' => 'Full HD видеокамера с 20-кратным оптическим зумом и 5-осевой стабилизацией изображения.',
                    'description_en' => 'Full HD camcorder with 20x optical zoom and 5-axis image stabilization.',
                    'image' => 'products/video_panasonic.jpg',
                    'hit' => 0,
                    'recommend' => 0,
                    'new' => 0,
                    'skus' => [
                        ['price' => 34990, 'count' => 6, 'options' => ['Цвет' => 'Черный']],
                    ],
                ],
            ],
        ]);
    }
}
