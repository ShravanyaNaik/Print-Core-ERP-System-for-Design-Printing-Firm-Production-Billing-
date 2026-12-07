<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('invoices', function (Blueprint $table) {

        if (!Schema::hasColumn('invoices', 'customer_phone')) {
            $table->string('customer_phone')->nullable();
        }

        if (!Schema::hasColumn('invoices', 'customer_email')) {
            $table->string('customer_email')->nullable();
        }

        if (!Schema::hasColumn('invoices', 'customer_gstin')) {
            $table->string('customer_gstin')->nullable();
        }

        if (!Schema::hasColumn('invoices', 'customer_address')) {
            $table->text('customer_address')->nullable();
        }
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            //
        });
    }
};
