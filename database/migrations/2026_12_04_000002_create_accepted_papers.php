<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('accepted_papers', function (Blueprint $table) {
            $table->string('paper_id')->primary();
            $table->string('title', 1000);
            $table->string('track');
            $table->string('paper_type');
        });
        Schema::create('accepted_paper_authors', function (Blueprint $table) {
            $table->string('email')->index();
            $table->string('paper_id');
            $table->primary(['paper_id','email']);
            $table->foreign('paper_id')->references('paper_id')->on('accepted_papers')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('accepted_paper_authors');
        Schema::dropIfExists('accepted_papers');
    }
};
