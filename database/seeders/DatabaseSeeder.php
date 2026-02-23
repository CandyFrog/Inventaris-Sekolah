<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Users
        User::create([
            'name' => 'Admin Sekolah',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Categories
        $cat1 = \App\Models\Category::create(['nama_kategori' => 'Elektronik']);
        $cat2 = \App\Models\Category::create(['nama_kategori' => 'Furniture']);
        $cat3 = \App\Models\Category::create(['nama_kategori' => 'Alat Tulis']);
    }
}
