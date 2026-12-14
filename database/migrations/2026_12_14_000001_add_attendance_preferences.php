<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('delegate_profiles', function (Blueprint $table) {
            $table->string('gala_dinner', 3)->nullable();
            $table->text('dietary_requirements')->nullable();
            $table->text('accessibility')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('delegate_profiles', fn (Blueprint $table) => $table->dropColumn(['gala_dinner', 'dietary_requirements', 'accessibility']));
    }
};
