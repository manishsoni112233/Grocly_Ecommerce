<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration to create the wishlist_product table
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wishlist_product', function (Blueprint $table) {
            $table->integer('Wishlist_ID');
            $table->integer('Product_ID');
            $table->timestamp('Added_At')->nullable()->useCurrent();
            $table->primary(['Wishlist_ID', 'Product_ID']);
            $table->foreign('Wishlist_ID')->references('Wishlist_ID')->on('wishlist');
            $table->foreign('Product_ID')->references('Product_ID')->on('product');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wishlist_product');
    }
};
