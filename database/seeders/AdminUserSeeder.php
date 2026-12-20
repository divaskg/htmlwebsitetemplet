<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('promotech.admin.email');
        $password = config('promotech.admin.password');

        if (! $email || ! $password) {
            if (! app()->isLocal()) {
                $this->command?->warn('ADMIN_EMAIL and ADMIN_PASSWORD are not set. No admin user was created.');

                return;
            }
            $email = 'admin@promotech.test';
            $password = 'password';
            $this->command?->warn('Local only: created admin@promotech.test with password "password".');
        }

        $user = User::query()->firstOrCreate(
            ['email' => $email],
            ['name' => 'Super Admin', 'password' => $password, 'is_active' => true],
        );
        $user->syncRoles(['Super Admin']);
    }
}
