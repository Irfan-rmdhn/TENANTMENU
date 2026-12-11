<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFactory extends Factory
{
    protected $model = Category::class;

    protected static array $menuCategories = [
        'Pastries',
        'Specialty Coffee',
        'Baked Goods',
        'Main Course',
        'Light Meals',
        'Desserts',
        'Seasonal Menu',
        'Meeting Package',
    ];

    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(self::$menuCategories),
            'description' => fake()->sentence(6),
            'module' => 'menu',
            'media_type' => 'image',
            'media_path' => 'categories/menu/default.webp',
            'is_active' => true,
        ];
    }
}
