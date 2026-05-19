<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// Migration to configure ORDS proxy access for the database user
return new class extends Migration
{
    public function up(): void
    {
        try {
            DB::statement('ALTER USER GROCLY_APP GRANT CONNECT THROUGH ORDS_PUBLIC_USER2');
        } catch (Exception $e) {
            // User or grant may already exist
        }

        try {
            DB::statement('ALTER USER GROCLY_APP GRANT CONNECT THROUGH APEX_PUBLIC_ROUTER');
        } catch (Exception $e) {
            //
        }
    }

    public function down(): void
    {
        try {
            DB::statement('ALTER USER GROCLY_APP REVOKE CONNECT THROUGH ORDS_PUBLIC_USER2');
        } catch (Exception $e) {
            //
        }

        try {
            DB::statement('ALTER USER GROCLY_APP REVOKE CONNECT THROUGH APEX_PUBLIC_ROUTER');
        } catch (Exception $e) {
            //
        }
    }
};
