<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            // === MENU ===
            [
                'name' => 'Makanan',
                'description' => 'Kategori makanan utama',
                'module' => 'menu',
                'media_type' => 'image',
                'media_path' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Minuman',
                'description' => 'Kategori minuman',
                'module' => 'menu',
                'media_type' => 'image',
                'media_path' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Paket Meeting',
                'description' => 'Paket konsumsi untuk meeting',
                'module' => 'menu',
                'media_type' => 'image',
                'media_path' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Pastries',
                'description' => 'Croissant, puff pastry, dan sejenisnya',
                'module' => 'menu',
                'media_type' => 'image',
                'media_path' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Specialty Coffee',
                'description' => 'Single origin, manual brew, signature coffee',
                'module' => 'menu',
                'media_type' => 'image',
                'media_path' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Baked Goods',
                'description' => 'Roti dan produk panggang',
                'module' => 'menu',
                'media_type' => 'image',
                'media_path' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Main Course',
                'description' => 'Menu utama',
                'module' => 'menu',
                'media_type' => 'image',
                'media_path' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Light Meals',
                'description' => 'Snack dan makanan ringan',
                'module' => 'menu',
                'media_type' => 'image',
                'media_path' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Desserts',
                'description' => 'Menu penutup',
                'module' => 'menu',
                'media_type' => 'image',
                'media_path' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Seasonal Menu',
                'description' => 'Menu musiman',
                'module' => 'menu',
                'media_type' => 'image',
                'media_path' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Specialty Menu',
                'description' => 'Menu khas',
                'module' => 'menu',
                'media_type' => 'image',
                'media_path' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Beverages',
                'description' => 'Menu minuman non-kopi',
                'module' => 'menu',
                'media_type' => 'image',
                'media_path' => null,
                'is_active' => true,
            ],

            // === TENANT ===
            [
                'name' => 'Tenant Favorit',
                'description' => 'Tenant pilihan terbaik',
                'module' => 'tenant',
                'media_type' => 'image',
                'media_path' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Tenant Baru',
                'description' => 'Tenant yang baru bergabung',
                'module' => 'tenant',
                'media_type' => null,
                'media_path' => null,
                'is_active' => true,
            ],

            // === PROMOTION ===
            [
                'name' => 'Promo Tahun Baru',
                'description' => 'Promo tahun baru',
                'module' => 'promotion',
                'media_type' => 'image',
                'media_path' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Promo Natal',
                'description' => 'Promo natal',
                'module' => 'promotion',
                'media_type' => 'image',
                'media_path' => null,
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                [
                    'name' => $category['name'],
                    'module' => $category['module'],
                ],
                $category
            );
        }
    }
}
