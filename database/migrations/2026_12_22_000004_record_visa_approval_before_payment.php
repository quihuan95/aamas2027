<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('delegate_visa_letters', function (Blueprint $table) {
            $table->foreignId('prepayment_approved_by')->nullable()->constrained('users');
            $table->timestamp('prepayment_approved_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('delegate_visa_letters', function (Blueprint $table) {
            $table->dropConstrainedForeignId('prepayment_approved_by');
            $table->dropColumn('prepayment_approved_at');
        });
    }
};
