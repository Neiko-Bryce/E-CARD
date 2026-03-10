<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Drop the old grades table if it exists
        Schema::dropIfExists('grades');

        // Drop grade_categories table if it exists
        Schema::dropIfExists('grade_categories');

        // Create simplified grades table
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('subject_id')->constrained()->onDelete('cascade');
            $table->foreignId('teacher_id')->constrained()->onDelete('cascade');
            $table->decimal('grade', 5, 2); // Simple grade value (e.g., 85.50)
            $table->string('period')->default('First Quarter'); // Grading period
            $table->text('remarks')->nullable();
            $table->date('grading_date');
            $table->timestamps();

            // Prevent duplicate grades for same student, subject, teacher, and period
            $table->unique(['student_id', 'subject_id', 'teacher_id', 'period']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('grades');
    }
};
