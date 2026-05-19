<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

// Seeder to insert a seed session record for the admin user
class SessionsSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('sessions')->updateOrInsert(
            ['id' => 'seed-session-admin'],
            [
                'user_id' => 1,
                'ip_address' => '127.0.0.1',
                'user_agent' => 'seed',
                'payload' => 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZXhhbXBsZSI7czo5OiJfcHJZX21lc3NhZ2UiO3M6MDoiIjtzOjUyOiJsb2dpbl93ZWJfNjViZTA2MjQwZTYzYmRkMjc1YjA4NmRkYjIxZjc4N2MxZGQ4NTU2MCI7aToxO30=',
                'last_activity' => time(),
            ],
        );
    }
}
