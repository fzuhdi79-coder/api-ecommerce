<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Panggil ProductSeeder untuk mengisi data produk
        $this->call([
            ProductSeeder::class,
        ]);
    }
}