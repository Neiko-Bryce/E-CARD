<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('subject_id')->constrained()->onDelete('cascade');
            $table->foreignId('grade_category_id')->constrained()->onDelete('cascade');
            $table->decimal('score', 5, 2)->nullable(); // Actual score
            $table->text('remarks')->nullable();
            $table->date('assessment_date');
            $table->timestamps();

            $table->unique(['student_id', 'subject_id', 'grade_category_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('grades');
    }
};
