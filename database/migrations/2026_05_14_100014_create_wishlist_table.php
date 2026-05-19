<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration to create the wishlist table
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wishlist', function (Blueprint $table) {
            $table->integer('Wishlist_ID')->primary();
            $table->integer('Customer_ID')->unique();
            $table->timestamp('Created_At')->useCurrent();
            $table->foreign('Customer_ID')->references('Customer_ID')->on('customer');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wishlist');
    }
};
