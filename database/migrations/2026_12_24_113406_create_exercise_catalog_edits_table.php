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
        Schema::create('exercise_catalog_edits', function (Blueprint $table) {
            $table->string('exercise_code', 16)->primary();
            $table->string('name', 160);
            $table->text('goal');
            $table->string('dose', 255);
            $table->string('equipment', 255);
            $table->string('target', 255);
            $table->text('safety');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exercise_catalog_edits');
    }
};
