<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration to create the offer table
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offer', function (Blueprint $table) {
            $table->integer('Offer_ID')->primary();
            $table->integer('Shop_ID');
            $table->string('Offer_Name', 100)->nullable();
            $table->decimal('Discount_Percentage', 5, 2)->nullable();
            $table->decimal('DiscountAmount', 10, 2)->nullable();
            $table->date('Start_Date')->nullable();
            $table->date('End_Date')->nullable();
            $table->boolean('Is_Active')->default(true);
            $table->string('Description', 300)->nullable();
            $table->foreign('Shop_ID')->references('Shop_ID')->on('shop');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offer');
    }
};
