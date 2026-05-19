<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration to create the order_product table
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_product', function (Blueprint $table) {
            $table->integer('Order_ID');
            $table->integer('Product_ID');
            $table->integer('Shop_ID')->nullable();
            $table->integer('Offer_ID')->nullable();
            $table->integer('Quantity');
            $table->decimal('UnitPrice', 10, 2);
            $table->decimal('Subtotal', 10, 2)->nullable();
            $table->primary(['Order_ID', 'Product_ID']);
            $table->foreign('Order_ID')->references('Order_ID')->on('orders');
            $table->foreign('Product_ID')->references('Product_ID')->on('product');
            $table->foreign('Shop_ID')->references('Shop_ID')->on('shop');
            $table->foreign('Offer_ID')->references('Offer_ID')->on('offer');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_product');
    }
};
