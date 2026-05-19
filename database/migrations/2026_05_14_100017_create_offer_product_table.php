<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration to create the offer_product table
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offer_product', function (Blueprint $table) {
            $table->integer('Offer_ID');
            $table->integer('Product_ID');
            $table->primary(['Offer_ID', 'Product_ID']);
            $table->foreign('Offer_ID')->references('Offer_ID')->on('offer');
            $table->foreign('Product_ID')->references('Product_ID')->on('product');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offer_product');
    }
};
