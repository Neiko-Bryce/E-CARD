<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GradeLevel extends Model
{
    use HasFactory;

    protected $table = 'grade_level';

    protected $fillable = [
        'name',
        'code',
        'order',
        'description',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer'
    ];

    // ✅ ADD APPENDS
    protected $appends = ['is_senior_high', 'is_junior_high', 'level_type'];

    public function sections()
    {
        return $this->hasMany(Section::class, 'grade_level_id');
    }

    // ✅ ADD THESE SCOPES
    // Scope for Senior High (Grades 11-12)
    public function scopeSeniorHigh($query)
    {
        return $query->whereIn('order', [11, 12]);
    }

    // Scope for Junior High (Grades 7-10)
    public function scopeJuniorHigh($query)
    {
        return $query->whereIn('order', [7, 8, 9, 10]);
    }

    // Scope for Elementary (Grades 1-6)
    public function scopeElementary($query)
    {
        return $query->whereIn('order', [1, 2, 3, 4, 5, 6]);
    }

    // ✅ ADD THESE ATTRIBUTE METHODS
    // Check if grade level is Senior High
    public function getIsSeniorHighAttribute()
    {
        return in_array($this->order, [11, 12]);
    }

    // Check if grade level is Junior High
    public function getIsJuniorHighAttribute()
    {
        return in_array($this->order, [7, 8, 9, 10]);
    }

    // Get level type
    public function getLevelTypeAttribute()
    {
        if ($this->is_senior_high) return 'senior_high';
        if ($this->is_junior_high) return 'junior_high';
        return 'elementary';
    }

    // Get sections with strands (for SHS)
    public function sectionsWithStrands()
    {
        return $this->sections()->with('strand.track');
    }

    // Get sections grouped by strand
    public function getSectionsByStrandAttribute()
    {
        return $this->sections()
            ->with('strand.track')
            ->get()
            ->groupBy('strand_id');
    }

    // Get available strands for this grade level
    public function getAvailableStrandsAttribute()
    {
        if (!$this->is_senior_high) {
            return collect();
        }

        return Strand::whereHas('sections', function($query) {
            $query->where('grade_level_id', $this->id);
        })->with('track')->get();
    }

    // Get unique tracks in this grade level
    public function getTracksAttribute()
    {
        if (!$this->is_senior_high) {
            return collect();
        }

        return Track::whereHas('strands.sections', function($query) {
            $query->where('grade_level_id', $this->id);
        })->get();
    }

    // Relationship with students
    public function students()
    {
        return $this->hasMany(Student::class, 'grade_level_id');
    }

    // Active sections only
    public function activeSections()
    {
        return $this->sections()->where('is_active', true);
    }

    // Scope for active grade levels
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Get sections count
    public function getSectionsCountAttribute()
    {
        return $this->sections()->count();
    }

    public function getActiveSectionsCountAttribute()
    {
        return $this->sections()->where('is_active', true)->count();
    }

    // Get all advisers for this grade level
    public function getAdvisersAttribute()
    {
        return $this->sections->filter(function($section) {
            return $section->adviser;
        })->pluck('adviser')->unique();
    }

    // Get sections with advisers
    public function getSectionsWithAdvisersAttribute()
    {
        return $this->sections->filter(function($section) {
            return $section->adviser;
        });
    }

    // Get count of sections with advisers
    public function getSectionsWithAdvisersCountAttribute()
    {
        return $this->sections->where('has_adviser', true)->count();
    }

    // Get count of sections without advisers
    public function getSectionsWithoutAdvisersCountAttribute()
    {
        return $this->sections->where('has_adviser', false)->count();
    }

    // Get unique advisers with their sections count
    public function getAdvisersWithCountAttribute()
    {
        $advisersWithCount = [];

        foreach ($this->sections as $section) {
            if ($section->adviser) {
                $adviserId = $section->adviser->id;
                if (!isset($advisersWithCount[$adviserId])) {
                    $advisersWithCount[$adviserId] = [
                        'adviser' => $section->adviser,
                        'sections_count' => 0
                    ];
                }
                $advisersWithCount[$adviserId]['sections_count']++;
            }
        }

        return collect($advisersWithCount);
    }

    public function subjects()
    {
        return $this->hasMany(Subject::class);
    }
}
