<?php
// database/migrations/xxxx_xx_xx_xxxxxx_add_strand_id_to_sections_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('sections', function (Blueprint $table) {
            $table->foreignId('strand_id')->nullable()->constrained()->onDelete('set null');

            // Update unique constraints
            $table->dropUnique(['grade_level_id', 'name']);
            $table->unique(['grade_level_id', 'strand_id', 'name']);
        });
    }

    public function down()
    {
        Schema::table('sections', function (Blueprint $table) {
            $table->dropForeign(['strand_id']);
            $table->dropColumn('strand_id');

            // Restore original unique constraints
            $table->unique(['grade_level_id', 'name']);
        });
    }
};
