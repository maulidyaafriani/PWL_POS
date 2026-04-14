<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

// ⬇️ WAJIB: import semua seeder
use Database\Seeders\LevelSeeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\KategoriSeeder;
use Database\Seeders\SupplierSeeder;
use Database\Seeders\BarangSeeder;
use Database\Seeders\StokSeeder;
use Database\Seeders\PenjualanSeeder;
use Database\Seeders\PenjualanDetailSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    // database/seeders/DatabaseSeeder.php
public function run()
{
    $this->call([
        KategoriSeeder::class,
        SupplierSeeder::class,
        BarangSeeder::class,
        StokSeeder::class,
        PenjualanSeeder::class,
        PenjualanDetailSeeder::class,
    ]);
}

}