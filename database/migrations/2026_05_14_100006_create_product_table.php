<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration to create the product table
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product', function (Blueprint $table) {
            $table->integer('Product_ID')->primary();
            $table->integer('Shop_ID');
            $table->integer('Category_ID');
            $table->string('Product_Name', 100);
            $table->decimal('Price', 10, 2);
            $table->string('Product_Description', 500)->nullable();
            $table->string('Allergens', 200)->nullable();
            $table->integer('Quantity_Per_Item');
            $table->integer('Stock_Available')->default(0);
            $table->integer('Minimum_Order')->default(1);
            $table->integer('Maximum_Order')->nullable();
            $table->boolean('Is_Available')->default(true);
            $table->string('Image_URL', 500)->nullable();
            $table->foreign('Shop_ID')->references('Shop_ID')->on('shop');
            $table->foreign('Category_ID')->references('Category_ID')->on('categorys');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product');
    }
};
