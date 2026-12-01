<?php

use App\Models\GroceryBrand;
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
        Schema::create('grocery_brands', function (Blueprint $table) {
            $table->id();
            $table->tinyText('name')->unique();
            $table->tinyText('pretty_name')->nullable();
            $table->foreignIdFor(GroceryProvider::class);
            $table->timestamps();
        });

        Schema::table('grocery_products', function (Blueprint $table) {
            $table->foreignIdFor(GroceryBrand::class)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grocery_brands');
    }
};
