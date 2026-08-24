<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use App\Models\Concerns\HasImage;

class Program extends Model
{
    use HasFactory, SoftDeletes, HasImage;

      protected array $imageFields = [
        'cover_image' => 'cover',
    ];

    protected $fillable = [
        'title', 'slug', 'subtitle', 'description', 'category',
        'duration', 'level', 'format', 'age_range', 'price', 'currency',
        'next_session', 'modules', 'outcomes', 'benefits',
        'cover_image', 'is_featured', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'modules' => 'array',
        'outcomes' => 'array',
        'benefits' => 'array',
        'price' => 'decimal:2',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

     public function getCoverImageUrlAttribute(): string
    {
        return $this->getImageUrl('cover_image', 'cover');
    }

    protected static function booted(): void
    {
        static::creating(function (Program $program) {
            if (empty($program->slug)) {
                $program->slug = Str::slug($program->title) . '-' . substr(md5(uniqid()), 0, 4);
            }
        });
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function getFormattedPriceAttribute(): string
    {
        return number_format($this->price, 0, ',', ' ') . ' ' . $this->currency;
    }

    public function getCategoryLabelAttribute(): string
    {
        return match($this->category) {
            'formation' => 'Formation',
            'passerelle' => 'Passerelle',
            'camp' => 'Camp',
            default => ucfirst($this->category),
        };
    }

    public function getLevelLabelAttribute(): string
    {
        return match($this->level) {
            'debutant' => 'Débutant',
            'intermediaire' => 'Intermédiaire',
            'avance' => 'Avancé',
            default => ucfirst($this->level),
        };
    }




}
