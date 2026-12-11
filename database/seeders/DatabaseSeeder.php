<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            SettingSeeder::class,
            RoleSeeder::class,
            CategorySeeder::class,
        ]);

        if (env('APP_ENV') == 'local') {
            $this->call([
                UserSeeder::class,
                DummyDataSeeder::class,
            ]);
        }
    }
}
