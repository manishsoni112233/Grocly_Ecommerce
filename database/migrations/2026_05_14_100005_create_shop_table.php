<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration to create the shop table
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shop', function (Blueprint $table) {
            $table->integer('Shop_ID')->primary();
            $table->integer('Trader_ID');
            $table->string('Shop_Name', 100);
            $table->string('Shop_Type', 50)->nullable();
            $table->string('Shop_Description', 500)->nullable();
            $table->string('Shop_Address', 200)->nullable();
            $table->string('Shop_Phone_Number', 20)->nullable();
            $table->string('Shop_Email', 100)->nullable();
            $table->boolean('IsActive')->default(true);
            $table->foreign('Trader_ID')->references('Trader_ID')->on('trader');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shop');
    }
};
