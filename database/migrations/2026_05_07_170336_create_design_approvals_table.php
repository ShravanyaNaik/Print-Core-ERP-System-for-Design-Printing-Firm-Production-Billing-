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
    Schema::create('design_approvals', function (Blueprint $table) {

        $table->id();

        $table->unsignedBigInteger('customer_id');
        $table->unsignedBigInteger('job_id');

        $table->string('design_file');

        $table->enum('approval_status', [
            'Pending',
            'Approved',
            'Rejected'
        ])->default('Pending');

        $table->text('comments')->nullable();

        $table->timestamp('approved_at')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('design_approvals');
    }
};
