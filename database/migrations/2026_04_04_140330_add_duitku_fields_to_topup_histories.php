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
        Schema::table('topup_histories', function (Blueprint $table) {
            $table->string('merchant_order_id')->nullable()->after('id');
            $table->string('reference')->nullable()->after('merchant_order_id');
            $table->string('payment_method')->nullable()->after('reference');
            $table->text('payment_url')->nullable()->after('payment_method');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('topup_histories', function (Blueprint $table) {
            $table->dropColumn(['merchant_order_id', 'reference', 'payment_method', 'payment_url']);
        });
    }
};
