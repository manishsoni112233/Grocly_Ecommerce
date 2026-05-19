<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration to create the orders table
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->integer('Order_ID')->primary();
            $table->integer('Customer_ID');
            $table->integer('Collection_Slot_ID');
            $table->timestamp('Order_Date')->useCurrent();
            $table->decimal('TotalAmount', 10, 2)->nullable();
            $table->string('Status', 20)->default('Pending');
            $table->string('VerifStatus', 20)->default('Pending');
            $table->timestamp('CreatedAt')->useCurrent();
            $table->foreign('Customer_ID')->references('Customer_ID')->on('customer');
            $table->foreign('Collection_Slot_ID')->references('Collection_Slot_ID')->on('collection_slot');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
