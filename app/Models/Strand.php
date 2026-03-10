<?php
// app/Models/Strand.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Strand extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'track_id',      // ✅ ADD THIS
        'name',
        'code',
        'description',
        'order',
        'is_active'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer'
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'full_name',
        'track_name'
    ];

    /**
     * Relationship with Track
     */
    public function track()
    {
        return $this->belongsTo(Track::class, 'track_id');
    }

    /**
     * Relationship with Sections
     */
    public function sections()
    {
        return $this->hasMany(Section::class, 'strand_id');
    }

    /**
     * Get the full name attribute (Track + Strand)
     */
    public function getFullNameAttribute()
    {
        if ($this->track) {
            return $this->track->name . ' - ' . $this->name;
        }
        return $this->name;
    }

    /**
     * Get the track name attribute
     */
    public function getTrackNameAttribute()
    {
        return $this->track ? $this->track->name : null;
    }

    /**
     * Get the track code attribute
     */
    public function getTrackCodeAttribute()
    {
        return $this->track ? $this->track->code : null;
    }

    /**
     * Scope active strands
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope ordered strands
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order')->orderBy('name');
    }

    /**
     * Scope strands by track
     */
    public function scopeByTrack($query, $trackId)
    {
        return $query->where('track_id', $trackId);
    }

    /**
     * Check if strand has sections
     */
    public function getHasSectionsAttribute()
    {
        return $this->sections()->exists();
    }

    /**
     * Get sections count
     */
    public function getSectionsCountAttribute()
    {
        return $this->sections()->count();
    }

    /**
     * Get active sections count
     */
    public function getActiveSectionsCountAttribute()
    {
        return $this->sections()->where('is_active', true)->count();
    }

    /**
     * Get students count through sections
     */
    public function getStudentsCountAttribute()
    {
        return $this->sections()->withCount('students')->get()->sum('students_count');
    }

    /**
     * Check if strand can be deleted (no sections attached)
     */
    public function getCanDeleteAttribute()
    {
        return !$this->sections()->exists();
    }
}
