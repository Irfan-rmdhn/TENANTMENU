<?php

namespace Database\Factories;

use App\Models\Tag;
use Illuminate\Database\Eloquent\Factories\Factory;

class TagFactory extends Factory
{
    protected $model = Tag::class;

    protected static array $tags = [
        'Best Seller',
        'Rekomendasi',
        'Favorit',
        'Baru',
        'Limited',
        'Promo',
        'Paling Laris',
        'Tanpa Gula',
        'Vegan Friendly',
        'Spicy',
        'Non Coffee',
        'Signature Menu',
        'Chef Recommendation',
        'Seasonal',
        'Meeting Package',
    ];

    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement(self::$tags),
            'description' => fake()->optional()->sentence(6),
        ];
    }
}
