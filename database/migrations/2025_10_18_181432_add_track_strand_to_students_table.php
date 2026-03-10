<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            // Add track and strand columns
            $table->foreignId('track_id')->nullable()->constrained('tracks')->onDelete('cascade');
            $table->foreignId('strand_id')->nullable()->constrained('strands')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropForeign(['track_id']);
            $table->dropForeign(['strand_id']);
            $table->dropColumn(['track_id', 'strand_id']);
        });
    }
};
