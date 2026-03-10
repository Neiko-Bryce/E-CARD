<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentCoreValue extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'core_value_id',
        'rating',
    ];

    protected $casts = [
        'rating' => 'string',
    ];

    /**
     * Get the student that owns the core value assessment.
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the core value that owns the assessment.
     */
    public function coreValue()
    {
        return $this->belongsTo(CoreValue::class);
    }

    /**
     * Get the rating description.
     */
    public function getRatingDescriptionAttribute()
    {
        $ratings = [
            'AD' => 'Always Observed',
            'SO' => 'Sometimes Observed',
            'RO' => 'Rarely Observed',
            'NO' => 'Not Observed',
        ];

        return $ratings[$this->rating] ?? 'Unknown';
    }
}
