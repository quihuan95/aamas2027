<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('delegate_draft_steps', function (Blueprint $table) {
            $table->string('email');
            $table->unsignedTinyInteger('step');
            $table->longText('payload');
            $table->timestamps();
            $table->primary(['email', 'step']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delegate_draft_steps');
    }
};
