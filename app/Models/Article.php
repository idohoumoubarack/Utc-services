<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Article extends Model
{
    use SoftDeletes, HasImage;

    protected $fillable = [
        'slug', 'title', 'category', 'excerpt', 'content',
        'author', 'role', 'published_at', 'read_time',
        'image', 'tags', 'meta_title', 'meta_description',
        'is_featured', 'is_active'
    ];

    protected $casts = [
        'published_at' => 'date',
        'tags' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    // ========== SCOPES ==========

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    // ========== ACCESSORS ==========

    public function getCategoryLabelAttribute(): string
    {
        return match($this->category) {
            'ideation' => 'Idéation',
            'tech' => 'Tech & Produit',
            'finance' => 'Finance & Légal',
            'growth' => 'Marketing & Vente',
            'stories' => 'Success Stories',
            default => ucfirst($this->category),
        };
    }

    public function getCategoryColorAttribute(): string
    {
        return match($this->category) {
            'ideation' => 'bg-blue-500',
            'tech' => 'bg-green-500',
            'finance' => 'bg-orange-500',
            'growth' => 'bg-purple-500',
            'stories' => 'bg-pink-500',
            default => 'bg-gray-500',
        };
    }

    public function getImageUrlAttribute(): string
    {
        return $this->image
            ? asset('storage/' . $this->image)
            : 'https://placehold.co/1200x600/2D3E51/FDD500?text=' . urlencode(Str::limit($this->title, 30));
    }

    public function getFormattedDateAttribute(): string
    {
        return $this->published_at?->format('d M Y') ?? 'Non publié';
    }

    public function getReadingTimeAttribute(): string
    {
        return $this->read_time ?? '5 min';
    }

    // ========== RELATIONS ==========

    public function scopeRelated($query, Article $article, int $limit = 3)
    {
        return $query->active()
            ->where('id', '!=', $article->id)
            ->where('category', $article->category)
            ->orderBy('published_at', 'desc')
            ->limit($limit);
    }

    // ========== BOOT ==========

    protected static function booted()
    {
        static::creating(function ($article) {
            if (empty($article->slug)) {
                $article->slug = Str::slug($article->title);
            }
        });
    }


        public const CATEGORIES = [
        'dev' => 'Développement',
        'academy' => 'Formation',
        'shine' => 'Entrepreneuriat',
        'news' => 'Actualités',
        'tech' => 'Tech & Produit', // Conservé pour rétrocompatibilité
        'stories' => 'Success Stories',
    ];

    // Assurez-vous que cet accessor existe pour le format de date en français
}
