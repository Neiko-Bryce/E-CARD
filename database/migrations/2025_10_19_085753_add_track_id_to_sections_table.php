<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('sections', function (Blueprint $table) {
            // Add track_id as nullable foreign key
            $table->foreignId('track_id')->nullable()->constrained()->onDelete('set null');

            // Update unique constraints to include track_id
            $table->dropUnique(['grade_level_id', 'strand_id', 'name']);
            $table->unique(['grade_level_id', 'track_id', 'strand_id', 'name']);
        });
    }

    public function down()
    {
        Schema::table('sections', function (Blueprint $table) {
            $table->dropForeign(['track_id']);
            $table->dropColumn('track_id');

            // Restore previous unique constraints
            $table->unique(['grade_level_id', 'strand_id', 'name']);
        });
    }
};
