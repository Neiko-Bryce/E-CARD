<?php
// database/migrations/2024_01_01_create_core_values_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('core_values', function (Blueprint $table) {
            $table->id();
            $table->string('core_value'); // Maka-Diyos, Makatao, etc.
            $table->text('behavior_statement'); // The specific behavior statement
            $table->integer('order')->default(0); // For ordering in the report
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // Prevent duplicates
            $table->unique(['core_value', 'behavior_statement']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('core_values');
    }
};
