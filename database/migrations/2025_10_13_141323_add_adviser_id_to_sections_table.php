<?php
// database/migrations/xxxx_xx_xx_xxxxxx_add_adviser_id_to_sections_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('sections', function (Blueprint $table) {
            $table->foreignId('adviser_id')->nullable()->constrained('teachers')->onDelete('set null');
            $table->boolean('has_adviser')->default(false);
        });
    }

    public function down()
    {
        Schema::table('sections', function (Blueprint $table) {
            $table->dropForeign(['adviser_id']);
            $table->dropColumn(['adviser_id', 'has_adviser']);
        });
    }
};
