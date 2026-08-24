<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Concerns\HasImage;
use Illuminate\Support\Str;

class Album extends Model
{
    use HasFactory, SoftDeletes,HasImage;

    protected array $imageFields = [
        'cover_image' => 'cover',
    ];

    protected $fillable = [
        'title', 'slug', 'description', 'category',
        'cover_image', 'program_id', 'event_date', 'location',
        'media_count', 'is_published', 'is_featured',
        'sort_order', 'views_count',
    ];

    protected $casts = [
        'event_date' => 'date',
        'is_published' => 'boolean',
        'is_featured' => 'boolean',
    ];
     public function getCoverImageUrlAttribute(): string
    {
        return $this->getImageUrl('cover_image', 'cover');
    }

    protected static function booted(): void
    {
        static::creating(function (Album $album) {
            if (empty($album->slug)) {
                $album->slug = Str::slug($album->title);
            }
        });

        // Mise à jour automatique du compteur de médias
        static::saved(function (Album $album) {
            $album->media_count = $album->media()->count();
            $album->saveQuietly();
        });
    }

    public function media()
    {
        return $this->hasMany(Media::class)->orderBy('sort_order');
    }

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function getCategoryLabelAttribute(): string
    {
        return match($this->category) {
            'evenement' => 'Événement',
            'formation' => 'Formation',
            'camp' => 'Camp',
            'projet' => 'Projet',
            'autre' => 'Autre',
            default => 'Inconnu',
        };
    }

    public function getFormattedSizeAttribute(): string
    {
        $totalSize = $this->media()->sum('file_size');

        if ($totalSize >= 1073741824) {
            return round($totalSize / 1073741824, 2) . ' Go';
        } elseif ($totalSize >= 1048576) {
            return round($totalSize / 1048576, 2) . ' Mo';
        } elseif ($totalSize >= 1024) {
            return round($totalSize / 1024, 2) . ' Ko';
        }

        return $totalSize . ' octets';
    }

}
