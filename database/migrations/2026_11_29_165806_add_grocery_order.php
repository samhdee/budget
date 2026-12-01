<?php

use App\Models\GroceryOrder;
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
        Schema::create('grocery_orders', function (Blueprint $table) {
            $table->id();
            $table->date('ordered_at');
            $table->tinyText('order_number')->unique();
            $table->timestamps();
            $table->index(['order_number']);
        });

        Schema::table('grocery_items', function (Blueprint $table) {
            $table->foreignIdFor(GroceryOrder::class);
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
