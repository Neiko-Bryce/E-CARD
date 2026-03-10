<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->enum('sex', ['male', 'female'])->default('male')->after('bdate');
            $table->string('school_year')->default('2024-2025')->after('grade_level');
            $table->enum('semester', ['first', 'second'])->default('first')->after('school_year');
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn(['sex', 'school_year', 'semester']);
        });
    }
};
