<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration to create the payment table
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment', function (Blueprint $table) {
            $table->integer('Payment_ID')->primary();
            $table->integer('Order_ID')->unique();
            $table->string('PayPalTransactionID', 100)->nullable();
            $table->string('PayPalEmail', 100)->nullable();
            $table->decimal('Amount', 10, 2)->nullable();
            $table->string('Status', 20)->default('Pending');
            $table->timestamp('Paid_At')->nullable();
            $table->foreign('Order_ID')->references('Order_ID')->on('orders');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment');
    }
};
