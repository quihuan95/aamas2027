<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('delegate_charges', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_ref', 34)->unique();
            $table->string('email')->index();
            $table->unsignedBigInteger('amount_vnd');
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
        Schema::create('onepay_attempts', function (Blueprint $table) {
            $table->string('reference', 34)->primary();
            $table->foreignId('charge_id')->constrained('delegate_charges');
            $table->string('status')->default('pending');
            $table->string('transaction_no')->nullable()->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('onepay_attempts');
        Schema::dropIfExists('delegate_charges');
    }
};
