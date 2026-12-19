<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('registration_allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('charge_id')->constrained('delegate_charges');
            $table->string('item');
            $table->date('day');
            $table->unsignedInteger('quantity');
            $table->timestamp('expires_at')->nullable();
            $table->index(['item','day']);
        });
        Schema::create('delegate_visa_letters', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->uuid('verification')->unique();
            $table->string('path');
            $table->timestamps();
        });
        Schema::create('registration_notices', function (Blueprint $table) {
            $table->foreignId('charge_id')->constrained('delegate_charges');
            $table->string('kind');
            $table->primary(['charge_id','kind']);
        });
        Schema::create('registration_group_members', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->foreignId('group_id')->constrained('registration_groups');
            $table->string('category');
            $table->string('package');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registration_notices');
        Schema::dropIfExists('delegate_visa_letters');
        Schema::dropIfExists('registration_group_members');
        Schema::dropIfExists('registration_allocations');
    }
};
