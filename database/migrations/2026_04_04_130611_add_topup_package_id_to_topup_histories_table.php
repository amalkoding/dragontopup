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
            $table->foreignId('topup_package_id')->nullable()->constrained()->onDelete('set null')->after('id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('topup_histories', function (Blueprint $table) {
            $table->dropForeign(['topup_package_id']);
            $table->dropColumn('topup_package_id');
        });
    }
};
