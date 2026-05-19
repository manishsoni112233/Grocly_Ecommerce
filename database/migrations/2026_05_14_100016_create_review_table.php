<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration to create the review table
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('review', function (Blueprint $table) {
            $table->integer('Review_ID')->primary();
            $table->integer('Product_ID');
            $table->integer('Customer_ID');
            $table->integer('Admin_ID')->nullable();
            $table->integer('Rating')->nullable();
            $table->string('Comments', 500)->nullable();
            $table->string('Status', 20)->default('Pending');
            $table->timestamp('Created_At')->useCurrent();
            $table->foreign('Product_ID')->references('Product_ID')->on('product');
            $table->foreign('Customer_ID')->references('Customer_ID')->on('customer');
            $table->foreign('Admin_ID')->references('Admin_ID')->on('admins');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('review');
    }
};
