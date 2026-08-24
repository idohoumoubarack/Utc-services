<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class IncubationProgram extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'slug', 'title', 'subtitle', 'duration', 'target', 'format',
        'description', 'modules', 'benefits', 'is_active', 'sort_order'
    ];

    protected $casts = [
        'modules' => 'array',
        'benefits' => 'array',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    protected static function booted()
    {
        static::creating(function ($program) {
            if (empty($program->slug)) {
                $program->slug = Str::slug($program->title);
            }
        });
    }
}
