<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('delegate_profiles', fn (Blueprint $table) => $table->string('full_name', 511)->nullable());
    }

    public function down(): void
    {
        Schema::table('delegate_profiles', fn (Blueprint $table) => $table->dropColumn('full_name'));
    }
};
