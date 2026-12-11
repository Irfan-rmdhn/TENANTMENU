<?php

namespace Database\Factories;

use App\Models\Promotion;
use App\Services\QrCodeService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Promotion>
 */
class PromotionFactory extends Factory
{
    protected $model = Promotion::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $start = Carbon::now()->subDays(rand(0, 5));
        $end = (clone $start)->addDays(rand(5, 30));

        $title = $this->faker->sentence(3);
        $slug = Str::slug($title);
        $qr_code_path = QrCodeService::generateQrAndSave(route('front.promotion.detail', $slug));

        return [
            'title' => $title,
            'slug' => $slug,
            'description' => $this->faker->sentence(12),
            'image' => null,
            'start_date' => $start,
            'end_date' => $end,
            'is_active' => true,
            'qr_code_path' => $qr_code_path,
        ];
    }
}
