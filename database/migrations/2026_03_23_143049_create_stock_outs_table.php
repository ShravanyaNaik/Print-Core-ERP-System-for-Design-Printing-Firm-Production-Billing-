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
    Schema::create('stock_outs', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('inventory_id');
    $table->integer('quantity');
    $table->string('reason')->nullable();
    $table->timestamps();

    $table->foreign('inventory_id')
          ->references('id')
          ->on('inventory_items')
          ->onDelete('cascade');
});
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_outs');
    }
};


