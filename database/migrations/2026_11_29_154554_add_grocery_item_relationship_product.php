<?php

use App\Models\GroceryCategory;
use App\Models\GroceryProduct;
use App\Models\GroceryProvider;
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
        Schema::table('grocery_items', function (Blueprint $table) {
            $table->foreignIdFor(GroceryProduct::class);
        });

        Schema::table('grocery_products', function (Blueprint $table) {
            $table->foreignIdFor(GroceryCategory::class);
            $table->foreignIdFor(GroceryProvider::class);
        });

        Schema::table('grocery_categories', function (Blueprint $table) {
            $table->foreignIdFor(GroceryProvider::class);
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
