<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
        ]);

        User::firstOrCreate([
            'email' => 'superadmin@funusantara.com',
        ], [
            'name' => 'Super Admin',
            'password' => 'Rahasi@FuNusantara2025',
        ])
            ->syncRoles('superadmin');

        if (! app()->isProduction()) {
            Role::get()
                ->each(function ($role) {
                    User::firstOrCreate([
                        'email' => "{$role->name}@funusantara.com",
                    ], [
                        'name' => $role->name,
                        'password' => 'Rahasia2025!',
                    ])
                        ->syncRoles($role->name);
                });
        }
    }
}
