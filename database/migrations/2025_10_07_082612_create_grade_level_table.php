<?php
// database/migrations/xxxx_xx_xx_xxxxxx_create_grade_levels_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('grade_level', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Grade 7, Grade 8, etc.
            $table->string('code')->unique(); // G7, G8, etc.
            $table->integer('order')->default(0); // For sorting
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('grade_level');
    }
};
