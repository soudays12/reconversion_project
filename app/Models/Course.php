<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    protected $fillable = [
        'title',
        'description',
        'objectives',
        'category',
        'duration_hours',
        'price',
        'level',
        'start_date',
        'end_date',
        'max_participants',
        'current_participants',
        'instructor',
        'location',
        'format',
        'image',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'start_date' => 'date',
        'end_date' => 'date'
    ];

    public function enrollments(): HasMany
    {
        return $this->hasMany(CourseEnrollment::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('start_date', '>=', now())->active();
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function getAvailableSeatsAttribute()
    {
        return $this->max_participants - $this->current_participants;
    }

    public function isAvailable()
    {
        return $this->is_active && $this->available_seats > 0;
    }
}
