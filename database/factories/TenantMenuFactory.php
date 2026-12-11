<?php

namespace Database\Factories;

use App\Models\TenantMenu;
use Illuminate\Database\Eloquent\Factories\Factory;

class TenantMenuFactory extends Factory
{
    protected $model = TenantMenu::class;

    protected static array $menuNames = [
        'Butter Croissant',
        'Chocolate Croissant',
        'Almond Danish',
        'Cinnamon Roll',
        'Banana Bread Slice',
        'Classic Cheesecake',
        'Tiramisu Cup',
        'Grilled Chicken Rice Bowl',
        'Beef Blackpepper',
        'Creamy Mushroom Pasta',
        'Spaghetti Aglio Olio',
        'Nasi Ayam Teriyaki',
        'French Fries',
        'Chicken Popcorn',
        'Caesar Salad',
        'Signature Fried Rice',
        'Manual Brew V60',
        'Cold Brew Coffee',
        'Cafe Latte',
        'Cappuccino',
        'Caramel Macchiato',
        'Matcha Latte',
        'Chocolate Hazelnut',
        'Fresh Lemon Tea',
    ];

    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement(self::$menuNames),
            'description' => fake()->sentence(8),
            'media_type' => fake()->randomElement(['image', 'video']),
            'media_path' => fake()->randomElement([
                'menus/sample-1.webp',
                'menus/sample-2.webp',
                'menus/sample-3.webp',
            ]),
            'price' => fake()->numberBetween(15000, 75000),
            'is_available' => true,
        ];
    }
}
