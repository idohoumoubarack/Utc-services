<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class CaseStudy extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'slug', 'title', 'client_name', 'description', 'long_description',
        'category', 'tags', 'image', 'result',
        'is_featured', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'tags' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public const CATEGORIES = [
        'services' => 'UTC-SERVICES',
        'academy' => 'UTC-ACADEMY',
        'shine' => 'UTC-SHINE',
    ];

    // ========== SCOPES ==========
    public function scopeActive($query) { return $query->where('is_active', true); }
    public function scopeFeatured($query) { return $query->where('is_featured', true); }

    // ========== ACCESSORS ==========
    public function getCategoryLabelAttribute(): string {
        return self::CATEGORIES[$this->category] ?? ucfirst($this->category);
    }

    public function getImageUrlAttribute(): string {
        return $this->image ? asset('storage/' . $this->image) : 'https://placehold.co/800x600/2D3E51/FDD500?text=Projet';
    }

    // ✅ Défense en profondeur (Règle 17) : Aplatit le JSON du Repeater Filament
    public function getFlattenedTagsAttribute(): array {
        if (!is_array($this->tags)) return [];
        return array_map(function ($item) {
            return is_array($item) ? ($item['item'] ?? '') : $item;
        }, $this->tags);
    }

    // ========== BOOT ==========
    protected static function booted() {
        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->title);
            }
        });
    }
}
