<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class ShineEvent extends Model
{
    use SoftDeletes, HasImage;

    protected $fillable = [
        'slug', 'title', 'type', 'event_date', 'time', 'location',
        'description', 'spots', 'image', 'is_past', 'is_active'
    ];

    protected $casts = [
        'event_date' => 'date',
        'is_past' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('is_past', false)
                     ->where('event_date', '>=', now());
    }

    public function scopePast($query)
    {
        return $query->where('is_past', true);
    }

    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'pitch' => 'Pitch Night',
            'workshop' => 'Workshop',
            'hackathon' => 'Hackathon',
            'demo' => 'Demo Day',
            default => ucfirst($this->type),
        };
    }

    public function getImageUrlAttribute(): string
    {
        return $this->image
            ? asset('storage/' . $this->image)
            : 'https://placehold.co/800x600/2D3E51/FDD500?text=' . urlencode($this->title);
    }

    protected static function booted()
    {
        static::creating(function ($event) {
            if (empty($event->slug)) {
                $event->slug = Str::slug($event->title);
            }
        });
    }
}
