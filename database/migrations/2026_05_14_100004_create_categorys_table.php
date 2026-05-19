<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration to create the categorys table
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categorys', function (Blueprint $table) {
            $table->integer('Category_ID')->primary();
            $table->string('Category_Name', 50);
            $table->string('Category_Description', 200)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categorys');
    }
};
