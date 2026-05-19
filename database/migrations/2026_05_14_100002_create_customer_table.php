<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration to create the customer table
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer', function (Blueprint $table) {
            $table->integer('Customer_ID')->primary();
            $table->string('Address_Line', 100)->nullable();
            $table->string('City', 50)->nullable();
            $table->string('Post_Code', 10)->nullable();
            $table->foreign('Customer_ID')->references('User_ID')->on('userr');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer');
    }
};
