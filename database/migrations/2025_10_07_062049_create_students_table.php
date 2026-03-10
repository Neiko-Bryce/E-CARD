<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('lrn_number')->unique();
            $table->string('name');
            $table->date('bdate');
            $table->enum('sex', ['male', 'female'])->default('male');
            $table->string('email')->unique();
            $table->text('address');
            $table->string('grade_level');
            $table->string('school_year')->default('2024-2025');
            $table->string('semester')->default('first');
            $table->string('phone_number')->nullable();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
