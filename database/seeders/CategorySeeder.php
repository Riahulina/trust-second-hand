<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Elektronik',
            'Handphone & Tablet',
            'Komputer & Laptop',
            'Fashion Pria',
            'Fashion Wanita',
            'Perabot Rumah',
            'Peralatan Dapur',
            'Buku & Alat Tulis',
            'Olahraga & Hobi',
            'Otomotif',
            'Mainan & Perlengkapan Bayi',
            'Lainnya',
        ];

        foreach ($categories as $name) {
            Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'is_active' => true]
            );
        }
    }
}
