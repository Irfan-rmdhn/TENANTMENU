<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Services\AppSettingService;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        collect([
            ['setting_key' => 'app_name', 'setting_value' => config('app.name'), 'description' => 'Application name'],
            // ['setting_key' => 'app_url', 'setting_value' => config('app.url'), 'description' => 'Application URL'],
            ['setting_key' => 'app_description', 'setting_value' => 'Tenant Guide', 'description' => 'Application description'],
            ['setting_key' => 'app_whatsapp_number', 'setting_value' => '628123456789', 'description' => 'Whatsapp number'],
            ['setting_key' => 'app_favicon', 'setting_value' => 'images/logo.png', 'description' => 'Application favicon'],
            ['setting_key' => 'app_logo', 'setting_value' => 'images/logo.webp', 'description' => 'Application logo'],
        ])->each(function ($value) {
            Setting::updateOrCreate([
                'setting_key' => $value['setting_key'],
            ], [
                'setting_value' => $value['setting_value'],
                'description' => $value['description'],
            ]);
        });

        app(AppSettingService::class)->clearCache();
    }
}
