<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Service extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'slug', 'title', 'subtitle', 'description', 'long_description',
        'category', 'icon', 'color', 'image',
        'features', 'benefits', 'technologies', 'process_steps',
        'starting_price', 'pricing_unit', 'price_on_request',
        'cta_label', 'cta_url',
        'meta_title', 'meta_description',
        'is_featured', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'features' => 'array',
        'benefits' => 'array',
        'technologies' => 'array',
        'process_steps' => 'array',
        'starting_price' => 'integer',
        'price_on_request' => 'boolean',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    // ========== CONSTANTES ==========

    public const CATEGORIES = [
        'web' => 'Développement Web',
        'mobile' => 'Applications Mobiles',
        'design' => 'Design UI/UX',
        'consulting' => 'Consulting IT',
        'ai-data' => 'Solutions IA & Data',
        'cloud' => 'Cloud & Infrastructure',
        'security' => 'Cybersécurité',
    ];

    public const CATEGORY_ICONS = [
        'web' => 'M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4',
        'mobile' => 'M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z',
        'design' => 'M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01',
        'consulting' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
        'ai-data' => 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
        'cloud' => 'M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z',
        'security' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
    ];

    public const CATEGORY_COLORS = [
        'web' => 'bg-blue-500',
        'mobile' => 'bg-purple-500',
        'design' => 'bg-pink-500',
        'consulting' => 'bg-indigo-500',
        'ai-data' => 'bg-orange-500',
        'cloud' => 'bg-cyan-500',
        'security' => 'bg-red-500',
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
        return self::CATEGORIES[$this->category] ?? ucfirst($this->category);
    }

    public function getIconPathAttribute(): string
    {
        return $this->icon ?: (self::CATEGORY_ICONS[$this->category] ?? self::CATEGORY_ICONS['web']);
    }

    public function getCategoryColorAttribute(): string
    {
        return $this->color ?: (self::CATEGORY_COLORS[$this->category] ?? 'bg-gray-500');
    }

    public function getImageUrlAttribute(): string
    {
        return $this->image
            ? asset('storage/' . $this->image)
            : 'https://placehold.co/1200x600/2D3E51/FDD500?text=' . urlencode($this->title);
    }

    public function getFormattedPriceAttribute(): string
    {
        if ($this->price_on_request || !$this->starting_price) {
            return 'Sur devis';
        }

        $formatted = number_format($this->starting_price, 0, ',', ' ');
        $unit = $this->pricing_unit ? ' ' . $this->pricing_unit : '';

        return "À partir de {$formatted} FCFA{$unit}";
    }

    public function getFlattenedFeaturesAttribute(): array
    {
        if (!is_array($this->features)) return [];

        return array_map(function ($item) {
            return is_array($item) ? ($item['item'] ?? '') : $item;
        }, $this->features);
    }

    public function getFlattenedBenefitsAttribute(): array
    {
        if (!is_array($this->benefits)) return [];

        return array_map(function ($item) {
            return is_array($item) ? ($item['item'] ?? '') : $item;
        }, $this->benefits);
    }

    public function getFlattenedTechnologiesAttribute(): array
    {
        if (!is_array($this->technologies)) return [];

        return array_map(function ($item) {
            return is_array($item) ? ($item['item'] ?? '') : $item;
        }, $this->technologies);
    }

    // ========== BOOT ==========

    protected static function booted()
    {
        static::creating(function ($service) {
            if (empty($service->slug)) {
                $service->slug = Str::slug($service->title);
            }
        });
    }
}
