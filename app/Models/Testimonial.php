<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Testimonial extends Model
{
    use HasFactory, SoftDeletes, HasImage;

    protected array $imageFields = [
        'photo' => 'avatar',
    ];

    protected $fillable = [
        'author_name', 'author_role', 'author_company', 'author_email',
        'message', 'rating', 'photo', 'source', 'program_id',
        'testimonial_date', 'is_verified', 'is_featured', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'rating' => 'integer',
        'testimonial_date' => 'date',
        'is_verified' => 'boolean',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function getPhotoUrlAttribute(): string
    {
        return $this->getImageUrl('photo', 'avatar');
    }

    public function getStarsDisplayAttribute(): string
    {
        return str_repeat('★', $this->rating) . str_repeat('☆', 5 - $this->rating);
    }

    public function getSourceLabelAttribute(): string
    {
        return match($this->source) {
            'website' => 'Site web',
            'google' => 'Google',
            'facebook' => 'Facebook',
            'email' => 'Email',
            'event' => 'Événement',
            'autre' => 'Autre',
            default => 'Inconnu',
        };
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true)->orderBy('sort_order');
    }

    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    public function scopeHighRating($query, int $min = 4)
    {
        return $query->where('rating', '>=', $min);
    }
}
