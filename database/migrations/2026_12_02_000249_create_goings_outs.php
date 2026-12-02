<?php

use App\Models\Outing;
use App\Models\Label;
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
        Schema::create('outings', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->float('amount');
            $table->timestamps();
        });

        Schema::create('outings_labels', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignIdFor(Outing::class, 'outing_id');
            $table->foreignIdFor(Label::class, 'label_id');
            $table->timestamps();
        });

        Schema::create('outings_items', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->date('occurred_at');
            $table->foreignIdFor(Outing::class);
            $table->foreignIdFor(Transaction::class)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('goings_outs');
    }
};
