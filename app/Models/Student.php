<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'lrn_number',
        'name',
        'bdate',
        'sex',
        'email',
        'address',
        'grade_level_id',
        'section_id',
        'track_id',
        'strand_id',
        'school_year',
        'semester',
        'phone_number',
        'role',
        'password',
    ];

    protected $casts = [
        'bdate' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Add accessors for formatted values
    public function getFormattedSexAttribute()
    {
        return ucfirst($this->sex);
    }

    public function getFormattedSemesterAttribute()
    {
        return ucfirst($this->semester) . ' Semester';
    }

    // Scope for filtering by semester
    public function scopeForSemester($query, $semester)
    {
        return $query->where('semester', $semester);
    }

    // Scope for filtering by school year
    public function scopeForSchoolYear($query, $schoolYear)
    {
        return $query->where('school_year', $schoolYear);
    }

    // Scope for filtering by sex
    public function scopeForSex($query, $sex)
    {
        return $query->where('sex', $sex);
    }

    /**
     * Get the user associated with the student by email
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'email', 'email');
    }

    /**
     * Get the grade level associated with the student.
     */
    public function gradeLevel()
    {
        return $this->belongsTo(GradeLevel::class, 'grade_level_id');
    }

    /**
     * Get the section associated with the student.
     */
    public function section()
    {
        return $this->belongsTo(Section::class, 'section_id');
    }

    /**
     * Get all subjects enrolled by the student.
     */
    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'student_subject')
                    ->withTimestamps();
    }

    public function grades(): HasMany
    {
        return $this->hasMany(Grade::class, 'student_id');
    }

    /**
     * Get grade for a specific subject
     */
    public function getGradeForSubject($subjectId): ?Grade
    {
        return $this->grades()
            ->where('subject_id', $subjectId)
            ->first();
    }

    public function coreValueAssessments()
    {
        return $this->hasMany(StudentCoreValue::class);
    }

    /**
     * Get the report data for the student.
     */
    public function report()
    {
        return $this->hasOne(StudentReport::class);
    }

    /**
     * Get core value assessment for a specific core value.
     */
    public function getCoreValueAssessment($coreValueId)
    {
        return $this->coreValueAssessments()
            ->where('core_value_id', $coreValueId)
            ->first();
    }

    /**
     * Get the track associated with the student.
     */
    public function track()
    {
        return $this->belongsTo(Track::class, 'track_id');
    }

    /**
     * Get the strand associated with the student.
     */
    public function strand()
    {
        return $this->belongsTo(Strand::class, 'strand_id');
    }

}
