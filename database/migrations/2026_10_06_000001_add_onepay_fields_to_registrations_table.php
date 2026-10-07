<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->string('onepay_txn_ref')->nullable()->after('paypal_order_id');
            $table->string('onepay_response_code')->nullable()->after('onepay_txn_ref');
            $table->string('onepay_transaction_status')->nullable()->after('onepay_response_code');
        });
    }

    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropColumn(['onepay_txn_ref', 'onepay_response_code', 'onepay_transaction_status']);
        });
    }
};
