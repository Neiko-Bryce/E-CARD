<?php
// app/Models/CoreValue.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CoreValue extends Model
{
    use HasFactory;

    protected $fillable = [
        'core_value',
        'behavior_statement',
        'order',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer'
    ];

    // Scope for active core values
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Order by order field
    public function scopeOrdered($query)
    {
        return $query->orderBy('order')->orderBy('core_value');
    }
}
