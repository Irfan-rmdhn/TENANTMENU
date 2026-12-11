<?php

namespace Database\Seeders;

use App\Models\Promotion;
use App\Models\Tag;
use App\Models\Tenant;
use App\Models\TenantMenu;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DummyDataSeeder extends Seeder
{
    // use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // specific user for userstamps
        $user = \App\Models\User::first();

        // Create categories
        $categories = \App\Models\Category::whereModule('tenant')->get();

        Tag::factory()->count(14)->create();

        Tenant::factory()
            ->count(3)
            ->state(function (array $attributes) use ($categories, $user) {
                return [
                    'category_id' => $categories->random()->id,
                    'created_by' => $user->id,
                    'updated_by' => $user->id,
                ];
            })
            ->has(
                TenantMenu::factory()
                    ->count(random_int(1, 6))
                    ->state(function (array $attributes) use ($user) {
                        $categories = \App\Models\Category::whereModule('menu')->get();

                        return [
                            'category_id' => $categories->random()->id,
                            'created_by' => $user->id,
                            'updated_by' => $user->id,
                            'hit' => random_int(1, 100),
                            'rating' => random_int(1, 5),
                        ];
                    })
                    ->afterCreating(function ($menu) {
                        $menu->tags()->attach(
                            // Tag::factory()->count(random_int(1, 3))->create()->pluck('id')
                            Tag::take(random_int(1, 3))->pluck('id')
                        );
                    }),
                'menus'
            )
            ->create()
            ->each(function ($tenant) use ($user) {

                $promotions = Promotion::factory()
                    ->count(2)
                    ->state(function (array $attributes) use ($user) {
                        $categories = \App\Models\Category::whereModule('promotion')->get();

                        return [
                            'category_id' => $categories->random()->id,
                            'created_by' => $user->id,
                            'updated_by' => $user->id,
                        ];
                    })
                    ->create();

                $tenant->menus->each(function ($menu) use ($promotions, $tenant) {

                    $promotion = $promotions->random();

                    $menu->promotions()->attach(
                        $promotion->id,
                        ['tenant_id' => $tenant->id,
                        'tenant_menu_id' => $menu->id,
                        'category_id' => $menu->category_id
                        ]
                    );
                });

                $tenant->tags()->attach(
                    Tag::take(random_int(1, 3))->pluck('id')
                );
            });
    }
}
