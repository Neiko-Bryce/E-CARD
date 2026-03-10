<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Grade extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'subject_id',
        'teacher_id',
        'grade',
        'period',
        'remarks',
        'grading_date'
    ];

    protected $casts = [
        'grade' => 'decimal:2',
        'grading_date' => 'date'
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }

    /**
     * Get grade with letter equivalent
     */
    public function getLetterGradeAttribute(): string
    {
        if ($this->grade >= 90) return 'A';
        if ($this->grade >= 80) return 'B';
        if ($this->grade >= 75) return 'C';
        return 'F';
    }

    /**
     * Check if grade is passing
     */
    public function getIsPassingAttribute(): bool
    {
        return $this->grade >= 75;
    }
}
