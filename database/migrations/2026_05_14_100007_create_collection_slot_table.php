<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration to create the collection_slot table
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('collection_slot', function (Blueprint $table) {
            $table->integer('Collection_Slot_ID')->primary();
            $table->date('Slot_Date');
            $table->string('Time_Range', 20);
            $table->string('Day_Of_Week', 10);
            $table->integer('Max_Orders')->default(20);
            $table->integer('Current_Order_Count')->default(0);
            $table->boolean('Is_Available')->default(true);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('collection_slot');
    }
};
