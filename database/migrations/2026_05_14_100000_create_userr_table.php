<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration to create the userr table
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('userr', function (Blueprint $table) {
            $table->integer('User_ID')->primary();
            $table->string('FirstName', 50);
            $table->string('LastName', 50);
            $table->string('Email', 100)->unique();
            $table->string('passwrd', 255);
            $table->string('Phone', 20)->nullable();
            $table->string('URole', 10);
            $table->boolean('IsVerified')->default(false);
            $table->boolean('IsActive')->default(true);
            $table->timestamp('Email_Verified_At')->nullable();
            $table->timestamp('CreatedAt')->useCurrent();
            $table->timestamp('UpdatedAt')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('userr');
    }
};
