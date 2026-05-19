<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration to create the admins table
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admins', function (Blueprint $table) {
            $table->integer('Admin_ID')->primary();
            $table->foreign('Admin_ID')->references('User_ID')->on('userr');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admins');
    }
};
