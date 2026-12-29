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
            $table->string('area', 32)->nullable();
            $table->string('phase', 32)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('exercise_catalog_edits', function (Blueprint $table) {
            $table->dropColumn(['area', 'phase']);
        });
    }
};
