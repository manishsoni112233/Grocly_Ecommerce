<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

// Seeder to insert a password reset token for the admin user
class PasswordResetTokensSeeder extends Seeder
{
    public function run(): void
    {
        $emails = ['sarah.mitchell@grocly.com'];

        foreach ($emails as $email) {
            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $email],
                ['token' => Str::random(60), 'created_at' => now()],
            );
        }
    }
}
