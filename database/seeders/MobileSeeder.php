<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class MobileSeeder extends Seeder
{
    use CategorySeederTrait;

    public function run()
    {
        $this->seedCategory([
            'name' => 'Мобильные телефоны',
            'name_en' => 'Mobile phones',
            'code' => 'mobiles',
            'description' => 'В этом разделе вы найдёте самые популярные мобильные телефоны по отличным ценам!',
            'description_en' => 'Mobile phones section with best prices for best popular phones!',
            'image' => 'categories/mobile.jpg',
            'products' => [
                [
                    'name' => 'iPhone X',
                    'name_en' => 'iPhone X',
                    'code' => 'iphone_x',
                    'description' => 'Безрамочный OLED-дисплей Super Retina 5.8″, Face ID и корпус из хирургической стали.',
                    'description_en' => 'Super Retina OLED display 5.8, Face ID and stainless steel frame.',
                    'image' => 'products/iphone_x.jpg',
                    'hit' => 1,
                    'recommend' => 1,
                    'new' => 0,
                    'skus' => [
                        ['price' => 34990, 'count' => 15, 'options' => ['Цвет' => 'Черный', 'Внутренняя память' => '64гб']],
                        ['price' => 39990, 'count' => 10, 'options' => ['Цвет' => 'Черный', 'Внутренняя память' => '256гб']],
                    ],
                ],
                [
                    'name' => 'iPhone XS Max',
                    'name_en' => 'iPhone XS Max',
                    'code' => 'iphone_xs_max',
                    'description' => 'Крупный дисплей 6.5″, процессор A12 Bionic и двойная камера с функцией Smart HDR.',
                    'description_en' => 'Large 6.5 display, A12 Bionic chip and dual camera with Smart HDR.',
                    'image' => 'products/iphone_x_silver.jpg',
                    'hit' => 0,
                    'recommend' => 1,
                    'new' => 1,
                    'skus' => [
                        ['price' => 42990, 'count' => 10, 'options' => ['Цвет' => 'Серебристый', 'Внутренняя память' => '64гб']],
                        ['price' => 48990, 'count' => 6,  'options' => ['Цвет' => 'Серебристый', 'Внутренняя память' => '256гб']],
                    ],
                ],
                [
                    'name' => 'HTC One S',
                    'name_en' => 'HTC One S',
                    'code' => 'htc_one_s',
                    'description' => 'Ультратонкий цельнометаллический корпус, экран Super AMOLED и фирменный звук Beats Audio.',
                    'description_en' => 'Ultra-thin unibody metal design, Super AMOLED screen and Beats Audio.',
                    'image' => 'products/htc_one_s.png',
                    'hit' => 0,
                    'recommend' => 0,
                    'new' => 0,
                    'skus' => [
                        ['price' => 11990, 'count' => 12, 'options' => ['Цвет' => 'Черный', 'Внутренняя память' => '16гб']],
                    ],
                ],
                [
                    'name' => 'iPhone SE',
                    'name_en' => 'iPhone SE',
                    'code' => 'iphone_se',
                    'description' => 'Классический компактный корпус 4″ с производительностью флагмана и камерой 12 Мп.',
                    'description_en' => 'Classic compact 4-inch body with flagship performance and 12MP camera.',
                    'image' => 'products/iphone_5.jpg',
                    'hit' => 1,
                    'recommend' => 0,
                    'new' => 0,
                    'skus' => [
                        ['price' => 14990, 'count' => 15, 'options' => ['Цвет' => 'Серебристый', 'Внутренняя память' => '32гб']],
                        ['price' => 17990, 'count' => 6,  'options' => ['Цвет' => 'Серебристый', 'Внутренняя память' => '64гб']],
                    ],
                ],
                [
                    'name' => 'Samsung Galaxy J6',
                    'name_en' => 'Samsung Galaxy J6',
                    'code' => 'samsung_j6',
                    'description' => 'Безграничный Super AMOLED экран 5.6″, сканер отпечатка пальца и емкий аккумулятор.',
                    'description_en' => 'Infinity Super AMOLED 5.6 display, fingerprint scanner and long battery life.',
                    'image' => 'products/samsung_j6.jpg',
                    'hit' => 0,
                    'recommend' => 0,
                    'new' => 1,
                    'skus' => [
                        ['price' => 10990, 'count' => 25, 'options' => ['Цвет' => 'Золотой', 'Внутренняя память' => '32гб']],
                        ['price' => 12490, 'count' => 14, 'options' => ['Цвет' => 'Золотой', 'Внутренняя память' => '64гб']],
                    ],
                ],
            ],
        ]);
    }
}
