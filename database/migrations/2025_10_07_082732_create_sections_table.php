<?php
// database/migrations/xxxx_xx_xx_xxxxxx_create_sections_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grade_level_id')->constrained('grade_level')->onDelete('cascade');
            $table->string('name'); // Section A, Section B, etc.
            $table->string('code'); // G7-A, G8-B, etc.
            $table->string('room_number')->nullable();
            $table->integer('capacity')->default(40);
            $table->integer('current_students')->default(0);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // Unique constraint to prevent duplicate sections in same grade
            $table->unique(['grade_level_id', 'name']);
            $table->unique('code');
        });
    }

    public function down()
    {
        Schema::dropIfExists('sections');
    }
};
