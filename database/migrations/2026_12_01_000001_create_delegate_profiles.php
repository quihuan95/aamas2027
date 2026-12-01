<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('delegate_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('given_name');
            $table->string('family_name');
            $table->string('badge_name', 30);
            $table->string('affiliation');
            $table->string('country', 2);
            $table->string('position');
            $table->string('phone')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delegate_profiles');
    }
};
