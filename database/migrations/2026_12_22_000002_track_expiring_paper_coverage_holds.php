<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('delegate_charges', function (Blueprint $table) {
            $table->timestamp('transfer_hold_until')->nullable()->index();
        });
        Schema::table('accepted_papers', function (Blueprint $table) {
            $table->foreignId('coverage_charge_id')->nullable()->constrained('delegate_charges')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('accepted_papers', fn (Blueprint $table) => $table->dropConstrainedForeignId('coverage_charge_id'));
        Schema::table('delegate_charges', function (Blueprint $table) {
            $table->dropIndex(['transfer_hold_until']);
            $table->dropColumn('transfer_hold_until');
        });
    }
};
