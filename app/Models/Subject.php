<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Subject extends Model
{
    use HasFactory;

    protected $fillable = [
        'subject_code',
        'subject_name',
        'grade_level_id',
        'semester',
        'track_id',
        'strand_id',
        'description',
        'subject_type'
    ];

    // Relationship with teachers
    public function teachers()
    {
        return $this->belongsToMany(Teacher::class, 'teacher_subject', 'subject_id', 'teacher_id')
                    ->withTimestamps();
    }

    // Relationship with GradeLevel - FIXED: Use 'id' as the foreign key
    public function gradeLevel(): BelongsTo
    {
        return $this->belongsTo(GradeLevel::class, 'grade_level_id', 'id');
    }

    // Relationship with Sections (many-to-many)
    public function sections(): BelongsToMany
    {
        return $this->belongsToMany(Section::class, 'subject_section')
                    ->withTimestamps();
    }

    // Relationship with Students (many-to-many through student_subject pivot)
    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Student::class, 'student_subject', 'subject_id', 'student_id')
                    ->withTimestamps();
    }

    // Relationship with Grades (one-to-many)
    public function grades(): HasMany
    {
        return $this->hasMany(Grade::class, 'subject_id', 'id');
    }

    // Accessor for backward compatibility
    public function getGradeLevelAttribute()
    {
        return $this->gradeLevel()->first()?->name;
    }

    // Scope for active grade levels
    public function scopeWhereActiveGradeLevel($query)
    {
        return $query->whereHas('gradeLevel', function($q) {
            $q->where('is_active', true);
        });
    }

    public function scopeForGradeLevel($query, $gradeLevel)
    {
        return $query->where('grade_level', $gradeLevel);
    }

    /**
     * Scope a query to only include subjects assigned to teachers
     */
    public function scopeAssigned($query)
    {
        return $query->has('teachers');
    }

    /**
     * Scope a query to only include subjects not assigned to any teacher
     */
    public function scopeUnassigned($query)
    {
        return $query->doesntHave('teachers');
    }

    /**
     * Calculate total weight of all grade categories
     */
    public function getTotalWeightAttribute()
    {
        return $this->gradeCategories()->sum('weight');
    }

    /**
     * Check if grade categories are properly configured (total weight = 100%)
     */
    public function getHasValidGradeCategoriesAttribute()
    {
        $totalWeight = $this->total_weight;
        return $totalWeight > 0 && $totalWeight <= 100;
    }

    // Scope for filtering by semester
    public function scopeForSemester($query, $semester)
    {
        return $query->where('semester', $semester);
    }

    // Accessor for formatted semester name
    public function getFormattedSemesterAttribute()
    {
        return ucfirst($this->semester) . ' Semester';
    }

    public function scopeFirstSemester($query)
    {
        return $query->where('semester', 'first');
    }

    public function scopeSecondSemester($query)
    {
        return $query->where('semester', 'second');
    }


     public function track(): BelongsTo
    {
        return $this->belongsTo(Track::class, 'track_id');
    }

    public function strand(): BelongsTo
    {
        return $this->belongsTo(Strand::class, 'strand_id');
    }


    // Add cast for subject_type if needed
    protected $casts = [
        // your existing casts
    ];

    // Add constants for subject types
    const TYPE_CORE = 'core';
    const TYPE_APPLIED = 'applied';
    const TYPE_SPECIALIZED = 'specialized';

    // Helper method to get all types
    public static function getSubjectTypes()
    {
        return [
            self::TYPE_CORE => 'Core',
            self::TYPE_APPLIED => 'Applied',
            self::TYPE_SPECIALIZED => 'Specialized'
        ];
    }

}
