<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('grocery_items', function (Blueprint $table) {
            $table->id();
            $table->tinyText('name')->unique();
            $table->float('price');
            $table->mediumText('description')->nullable();
            $table->timestamps();
            $table->index(['name', 'ordered_at', 'price']);
        });

        Schema::create('grocery_products', function (Blueprint $table) {
            $table->id();
            $table->tinyText('name');
            $table->tinyText('pretty_name');
            $table->mediumText('description')->nullable();
            $table->timestamps();
            $table->index(['name']);
        });

        Schema::create('grocery_categories', function (Blueprint $table) {
            $table->id();
            $table->tinyText('name');
            $table->mediumText('description')->nullable();
            $table->timestamps();
            $table->index(['name']);
        });

        Schema::create('grocery_provider', function (Blueprint $table) {
            $table->id();
            $table->tinyText('name');
            $table->mediumText('description')->nullable();
            $table->timestamps();
            $table->index(['name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
