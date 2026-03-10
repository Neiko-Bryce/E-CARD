<?php
// app/Models/SchoolYear.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolYear extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'start_year',
        'end_year',
        'is_current'
    ];

    protected $casts = [
        'is_current' => 'boolean',
        'start_year' => 'integer',
        'end_year' => 'integer'
    ];

    // Relationship with AdvisoryCoreValue
    public function advisoryCoreValues()
    {
        return $this->hasMany(AdvisoryCoreValue::class);
    }

    // Accessor for display name
    public function getDisplayNameAttribute()
    {
        return "{$this->start_year} - {$this->end_year}";
    }
}
