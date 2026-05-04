<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $fillable = [
        'title',
        'description',
        'post_date',
        'is_active',
    ];

    protected $casts = [
        'post_date'  => 'date',
        'is_active'  => 'boolean',
    ];

    public function getFormattedDateAttribute(): ?string
    {
        return $this->post_date?->format('F d, Y');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
