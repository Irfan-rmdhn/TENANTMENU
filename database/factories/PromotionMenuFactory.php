<?php

namespace Database\Factories;

use App\Models\Promotion;
use App\Models\PromotionMenu;
use App\Models\Tenant;
use App\Models\TenantMenu;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PromotionMenu>
 */
class PromotionMenuFactory extends Factory
{
    protected $model = PromotionMenu::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'promotion_id' => Promotion::factory(),
            'tenant_id' => Tenant::factory(),
            'tenant_menu_id' => TenantMenu::factory(),
        ];
    }
}
