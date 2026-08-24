<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Startup extends Model
{
    use SoftDeletes, HasImage;

    protected $fillable = [
        'slug', 'name', 'founder', 'sector', 'stage', 'description',
        'metric', 'image', 'metrics', 'is_featured', 'is_active'
    ];

    protected $casts = [
        'metrics' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function getSectorLabelAttribute(): string
    {
        return match($this->sector) {
            'fintech' => 'FinTech',
            'edtech' => 'EdTech',
            'agritech' => 'AgriTech',
            'ecommerce' => 'E-commerce',
            'services' => 'Services',
            default => ucfirst($this->sector),
        };
    }

    public function getImageUrlAttribute(): string
    {
        return $this->image
            ? asset('storage/' . $this->image)
            : 'https://placehold.co/600x400/2D3E51/FDD500?text=' . urlencode($this->name);
    }

    protected static function booted()
    {
        static::creating(function ($startup) {
            if (empty($startup->slug)) {
                $startup->slug = Str::slug($startup->name);
            }
        });
    }
}
