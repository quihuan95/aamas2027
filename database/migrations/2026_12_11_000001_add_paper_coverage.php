<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('accepted_papers', fn (Blueprint $table) => $table->string('registered_by_email')->nullable());
    }

    public function down(): void
    {
        Schema::table('accepted_papers', fn (Blueprint $table) => $table->dropColumn('registered_by_email'));
    }
};
