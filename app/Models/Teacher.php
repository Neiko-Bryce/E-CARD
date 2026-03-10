<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'teacher_id',
        'name',
        'bdate',
        'email',
        'phone_number',
        'address',
        'password',
        'role',
        'user_id',
    ];

    protected $casts = [
        'bdate' => 'date',
        'hire_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the user associated with the teacher.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the subjects taught by the teacher.
     */
    public function sections()
    {
        return $this->belongsToMany(Section::class, 'teacher_section');
    }

    // If you have a direct grade_level relationship
    public function gradeLevel()
    {
        return $this->belongsTo(GradeLevel::class, 'grade_level_id');
    }

    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'teacher_subject', 'teacher_id', 'subject_id');
    }

    public function grades(): HasMany
    {
        return $this->hasMany(Grade::class, 'teacher_id');
    }

    public function advisedSections()
    {
        return $this->hasMany(Section::class, 'adviser_id');
    }

    /**
     * Generate a unique teacher ID
     */
    public static function generateTeacherId()
    {
        $year = date('Y');
        $lastTeacher = self::where('teacher_id', 'like', 'T' . $year . '%')
            ->orderBy('teacher_id', 'desc')
            ->first();

        if ($lastTeacher) {
            $lastNumber = intval(substr($lastTeacher->teacher_id, -4));
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }

        return 'T' . $year . $newNumber;
    }

    // Get grade levels through sections
    public function gradeLevels()
    {
        return $this->hasManyThrough(
            GradeLevel::class,
            Section::class,
            'teacher_id', // Foreign key on sections table
            'id', // Foreign key on grade_levels table
            'id', // Local key on teachers table
            'grade_level_id' // Local key on sections table
        );
    }

    // In your Teacher model
    public function canTeachSubject($subjectId)
    {
        $subject = Subject::find($subjectId);
        if (!$subject) return false;

        // Check if teacher already teaches this subject code in a different semester
        $conflictingSubject = $this->subjects()
            ->where('subject_code', $subject->subject_code)
            ->where('semester', '!=', $subject->semester)
            ->exists();

        return !$conflictingSubject;
    }
}
