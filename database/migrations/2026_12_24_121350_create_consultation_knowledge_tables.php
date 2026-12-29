<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('consultation_rules', function (Blueprint $table): void {
            $table->string('code', 32)->primary();
            $table->unsignedSmallInteger('priority');
            $table->string('stage', 32);
            $table->json('conditions');
            $table->json('conclusions');
            $table->json('details')->nullable();
        });

        Schema::create('consultation_knowledge_reviews', function (Blueprint $table): void {
            $table->string('signature', 64)->primary();
            $table->string('reviewer', 160);
            $table->string('reference', 500);
            $table->date('reviewed_on');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consultation_knowledge_reviews');
        Schema::dropIfExists('consultation_rules');
    }
};
