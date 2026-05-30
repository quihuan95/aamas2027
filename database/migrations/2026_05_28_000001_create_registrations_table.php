<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->string('txn_ref')->unique();
            $table->string('full_name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('affiliation')->nullable();
            $table->string('category');
            $table->string('participant_type');
            $table->unsignedInteger('amount_usd');
            $table->unsignedBigInteger('amount_vnd');
            $table->string('status')->default('pending');
            $table->string('vnp_response_code')->nullable();
            $table->string('vnp_transaction_status')->nullable();
            $table->string('vnp_transaction_no')->nullable();
            $table->string('vnp_bank_code')->nullable();
            $table->string('vnp_pay_date')->nullable();
            $table->string('vnp_order_info')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('ipn_confirmed_at')->nullable();
            $table->timestamps();

            $table->index('email');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
