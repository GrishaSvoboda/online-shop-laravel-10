<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call(UsersTableSeeder::class);
        $this->call(CurrencySeeder::class);
        $this->call(PropertySeeder::class);
        $this->call(MobileSeeder::class);
        $this->call(PortableSeeder::class);
        $this->call(ApplianceSeeder::class);
    }
}
