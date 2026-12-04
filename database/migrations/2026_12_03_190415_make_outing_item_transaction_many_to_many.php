<?php

use App\Models\Outing;
use App\Models\OutingItem;
use App\Models\Transaction;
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
        Schema::create('outings_items_transactions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignIdFor(OutingItem::class, 'outing_item_id');
            $table->foreignIdFor(Transaction::class, 'transaction_id');
            $table->timestamps();
        });

        Schema::create('outings_items_outings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignIdFor(OutingItem::class, 'outing_item_id');
            $table->foreignIdFor(Outing::class, 'outing_id');
            $table->timestamps();
        });

        Schema::table('outings_items', function (Blueprint $table) {
            $table->dropColumn('transaction_id');
            $table->dropColumn('outing_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('outings_items_transactions');
    }
};
