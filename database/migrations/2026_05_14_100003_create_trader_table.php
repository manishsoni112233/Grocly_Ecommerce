<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration to create the trader table
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trader', function (Blueprint $table) {
            $table->integer('Trader_ID')->primary();
            $table->string('Business_Name', 100);
            $table->string('Business_Contact_Number', 20)->nullable();
            $table->foreign('Trader_ID')->references('User_ID')->on('userr');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trader');
    }
};
