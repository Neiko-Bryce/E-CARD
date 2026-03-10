<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'adviser_comments',
        'school_year',
    ];

    /**
     * Get the student that owns the report.
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the current school year.
     */
    public static function getCurrentSchoolYear()
    {
        $currentYear = date('Y');
        $nextYear = $currentYear + 1;
        return "{$currentYear}-{$nextYear}";
    }
}
