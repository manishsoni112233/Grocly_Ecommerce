<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration to create the cart table
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cart', function (Blueprint $table) {
            $table->integer('Cart_ID')->primary();
            $table->integer('Customer_ID')->unique();
            $table->timestamp('Created_At')->useCurrent();
            $table->timestamp('Updated_At')->useCurrent();
            $table->foreign('Customer_ID')->references('Customer_ID')->on('customer');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cart');
    }
};
