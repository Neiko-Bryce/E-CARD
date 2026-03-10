<?php
// In your create_advisory_core_values_table migration

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('advisory_core_values', function (Blueprint $table) {
            $table->id();
            $table->string('core_value');
            $table->text('behavior_statement');
            $table->enum('quarter', [1, 2, 3, 4]);
            $table->enum('rating', ['AO', 'SO', 'RO', 'NO']);
            $table->text('remarks')->nullable();

            // Change these to regular columns instead of foreign keys
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('school_year_id');

            $table->timestamps();

            // Remove or comment out the foreign key constraints
            // $table->foreignId('student_id')->constrained()->onDelete('cascade');
            // $table->foreignId('school_year_id')->constrained()->onDelete('cascade');

            // Keep the unique constraint
            $table->unique(['student_id', 'school_year_id', 'core_value', 'behavior_statement', 'quarter']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('advisory_core_values');
    }
};
