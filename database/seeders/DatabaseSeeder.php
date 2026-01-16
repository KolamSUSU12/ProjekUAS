<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Brand;
use App\Models\Category;
use Illuminate\Support\Str; // Tambahkan ini agar bisa buat slug otomatis

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Data Brand (Disertai Slug)
        // Kita pakai Str::slug() atau tulis manual stringnya
        Brand::create(['name' => 'Wardah', 'slug' => 'wardah']);
        Brand::create(['name' => 'Make Over', 'slug' => 'make-over']);
        Brand::create(['name' => 'Emina', 'slug' => 'emina']);
        Brand::create(['name' => 'Somethinc', 'slug' => 'somethinc']);
        Brand::create(['name' => 'Avoskin', 'slug' => 'avoskin']);

        // 2. Buat Data Kategori
        // PENTING: Jika nanti error lagi bilang "slug" di categories, 
        // tambahkan 'slug' => '...' di bawah ini juga.
        Category::create(['name' => 'Lipstick', 'slug' => 'lipstick']);
        Category::create(['name' => 'Bedak (Powder)', 'slug' => 'bedak-powder']);
        Category::create(['name' => 'Skincare', 'slug' => 'skincare']);
        Category::create(['name' => 'Foundation', 'slug' => 'foundation']);
        Category::create(['name' => 'Masker', 'slug' => 'masker']);
    }
}