<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('registration_groups', function (Blueprint $table) {
            $table->id();
            $table->string('payer')->index();
            $table->text('roster');
            $table->foreignId('charge_id')->nullable()->unique()->constrained('delegate_charges');
            $table->timestamps();
        });
        Schema::create('registration_settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->json('value');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registration_groups');
        Schema::dropIfExists('registration_settings');
    }
};
