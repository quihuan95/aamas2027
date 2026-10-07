<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->unsignedBigInteger('processing_fee_vnd')->default(0)->after('amount_vnd');
            $table->unsignedBigInteger('total_amount_vnd')->nullable()->after('processing_fee_vnd');
        });
    }

    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropColumn([
                'processing_fee_vnd',
                'total_amount_vnd',
            ]);
        });
    }
};
