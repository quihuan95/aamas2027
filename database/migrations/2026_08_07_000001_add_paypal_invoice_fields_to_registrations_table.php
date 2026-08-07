<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->decimal('processing_fee_usd', 8, 2)->default(0)->after('amount_usd');
            $table->decimal('total_amount_usd', 8, 2)->nullable()->after('processing_fee_usd');
            $table->string('paypal_order_id')->nullable()->after('vnp_order_info');
            $table->boolean('invoice_required')->default(false)->after('payment_method');
            $table->string('invoice_name')->nullable()->after('invoice_required');
            $table->string('invoice_tax_code')->nullable()->after('invoice_name');
            $table->text('invoice_address')->nullable()->after('invoice_tax_code');
            $table->boolean('certificate_required')->default(false)->after('invoice_address');
        });
    }

    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropColumn([
                'processing_fee_usd',
                'total_amount_usd',
                'paypal_order_id',
                'invoice_required',
                'invoice_name',
                'invoice_tax_code',
                'invoice_address',
                'certificate_required',
            ]);
        });
    }
};
