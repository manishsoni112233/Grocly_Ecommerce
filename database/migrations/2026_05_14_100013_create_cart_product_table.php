<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration to create the cart_product table
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cart_product', function (Blueprint $table) {
            $table->integer('Cart_ID');
            $table->integer('Product_ID');
            $table->integer('Quantity');
            $table->decimal('UnitPrice', 10, 2)->nullable();
            $table->timestamp('AddedAt')->nullable()->useCurrent();
            $table->primary(['Cart_ID', 'Product_ID']);
            $table->foreign('Cart_ID')->references('Cart_ID')->on('cart');
            $table->foreign('Product_ID')->references('Product_ID')->on('product');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cart_product');
    }
};
