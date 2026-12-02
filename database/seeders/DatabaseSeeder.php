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
        $this->call([
            UserSeeder::class,     // Seeder akun admin & kasir yang dibuat sebelumnya
            ProductSeeder::class,  // <--- Tambahkan baris ini di sini
        ]);
    }
}
