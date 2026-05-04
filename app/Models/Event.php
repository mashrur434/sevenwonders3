<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'event_date',
        'venue',
        'city',
        'state',
        'latitude',
        'longitude',
        'ticket_url',
        'image',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'event_date' => 'date',
        'latitude'  => 'float',
        'longitude' => 'float',
        'is_active'  => 'boolean',
    ];

    public function getFormattedDateAttribute(): string
    {
        return $this->event_date->format('l F d Y');
    }

    public function getDaysToGoAttribute(): int
    {
        return (int) now()->startOfDay()->diffInDays($this->event_date, false);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeUpcoming($query)
    {
        return $query->whereDate('event_date', '>=', now());
    }
}
