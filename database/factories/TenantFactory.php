<?php

namespace Database\Factories;

use App\Models\Tenant;
use App\Services\QrCodeService;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tenant>
 */
class TenantFactory extends Factory
{
    protected $model = Tenant::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = $this->faker->company;
        $slug = Str::slug($name).'-'.$this->faker->unique()->numberBetween(100, 999);

        $qr_code_path = QrCodeService::generateQrAndSave(route('front.tenant.detail', $slug));

        return [
            'name' => $name,
            'slug' => $slug,
            'description' => $this->faker->sentence(12),
            'photo' => null,
            'whatsapp_number' => '62'.$this->faker->numberBetween(8000000000, 8999999999),
            'qr_code_path' => $qr_code_path,
            'is_active' => true,
        ];
    }
}
