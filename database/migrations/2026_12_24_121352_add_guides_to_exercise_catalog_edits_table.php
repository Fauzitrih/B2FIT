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
        Schema::table('exercise_catalog_edits', function (Blueprint $table) {
            $table->text('instructions')->nullable();
            $table->string('guide_url', 500)->nullable();
            $table->string('image_url', 500)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('exercise_catalog_edits', function (Blueprint $table) {
            $table->dropColumn(['instructions', 'guide_url', 'image_url']);
        });
    }
};
