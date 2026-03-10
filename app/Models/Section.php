<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    use HasFactory;

    protected $fillable = [
        'grade_level_id',
        'strand_id',
        'track_id',
        'name',
        'code',
        'room_number',
        'capacity',
        'current_students',
        'description',
        'is_active',
        'adviser_id'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'capacity' => 'integer',
        'current_students' => 'integer'
    ];

    // Automatically calculate has_adviser attribute
    protected $appends = ['has_adviser', 'is_senior_high', 'full_name']; // ✅ ADD full_name

    // ✅ ADD THESE RELATIONSHIPS
    public function strand()
    {
        return $this->belongsTo(Strand::class, 'strand_id');
    }

    public function track()
    {
        return $this->belongsTo(Track::class, 'track_id');
    }

    public function gradeLevel()
    {
        return $this->belongsTo(GradeLevel::class, 'grade_level_id');
    }

    // Relationship with students
    public function students()
    {
        return $this->hasMany(Student::class, 'section_id');
    }

    // Relationship with adviser (Teacher model)
    public function adviser()
    {
        return $this->belongsTo(Teacher::class, 'adviser_id');
    }

    // ✅ ADD THESE METHODS
    // Check if section is for Senior High (Grade 11 or 12)
    public function getIsSeniorHighAttribute()
    {
        return $this->gradeLevel && in_array($this->gradeLevel->order, [11, 12]);
    }

    // Get full section name with strand if applicable
    public function getFullNameAttribute()
    {
        $baseName = $this->name;

        if ($this->is_senior_high && $this->strand) {
            return "{$baseName} - {$this->strand->name}";
        }

        return $baseName;
    }

    // Get section name with grade level and strand
    public function getCompleteNameAttribute()
    {
        $gradeName = $this->gradeLevel ? $this->gradeLevel->name : '';
        $sectionName = $this->name;

        if ($this->is_senior_high && $this->strand) {
            return "{$gradeName} - {$this->strand->name} - {$sectionName}";
        }

        return "{$gradeName} - {$sectionName}";
    }

    // Scope for sections with strands (SHS)
    public function scopeWithStrand($query)
    {
        return $query->whereNotNull('strand_id');
    }

    // Scope for sections without strands (JHS/Elementary)
    public function scopeWithoutStrand($query)
    {
        return $query->whereNull('strand_id');
    }

    // Scope for sections by strand
    public function scopeByStrand($query, $strandId)
    {
        return $query->where('strand_id', $strandId);
    }

    // Scope for sections by track
    public function scopeByTrack($query, $trackId)
    {
        return $query->whereHas('strand', function($q) use ($trackId) {
            $q->where('track_id', $trackId);
        });
    }

    // Check if section has strand
    public function getHasStrandAttribute()
    {
        return !is_null($this->strand_id);
    }

    // Active sections only
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Check if section has adviser
    public function getHasAdviserAttribute()
    {
        return !is_null($this->adviser_id);
    }

    // Check if section has available capacity
    public function getHasAvailableCapacityAttribute()
    {
        return $this->current_students < $this->capacity;
    }

    // Get available seats
    public function getAvailableSeatsAttribute()
    {
        return $this->capacity - $this->current_students;
    }

    // Update student count
    public function updateStudentCount()
    {
        $this->update([
            'current_students' => $this->students()->count()
        ]);
    }

    public function advisedSections()
    {
        return $this->hasMany(Section::class, 'adviser_id');
    }
}
