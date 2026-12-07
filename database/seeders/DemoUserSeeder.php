<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

// Creates (or updates) the admin account from ADMIN_EMAIL / ADMIN_PASSWORD in .env
// (on Laravel Cloud: Environment variables). Never hard-code the password here.
class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (! $email || ! $password) {
            $this->command?->warn('ADMIN_EMAIL / ADMIN_PASSWORD غير محددين؛ لم يُنشأ حساب المدير.');

            return;
        }

        $user = User::firstOrNew(['email' => $email]);
        $user->forceFill([
            'name' => $user->name ?? 'مدير الموقع',
            'password' => $password,
            'is_admin' => true, // not mass-assignable on purpose, so users can't make themselves admin
        ])->save();
    }
}
