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
        Schema::create('job_orders', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('order_id')->nullable();
    $table->unsignedBigInteger('design_id')->nullable();

    $table->string('print_type'); // offset, digital, flex
    $table->string('status')->default('Job Created');
    $table->text('remarks')->nullable();

    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_orders');
    }
};
