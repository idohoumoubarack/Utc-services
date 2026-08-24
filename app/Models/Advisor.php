<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Advisor extends Model
{
    use SoftDeletes, HasImage;

    protected $fillable = [
        'name', 'role', 'category', 'expertise', 'bio',
        'image', 'linkedin', 'is_active', 'sort_order'
    ];

    protected $casts = [
        'expertise' => 'array',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getCategoryLabelAttribute(): string
    {
        return match($this->category) {
            'tech' => 'Tech & Produit',
            'business' => 'Business & Stratégie',
            'marketing' => 'Marketing & Growth',
            'legal' => 'Juridique & Finance',
            default => ucfirst($this->category),
        };
    }

    public function getPhotoUrlAttribute(): string
    {
        return $this->image
            ? asset('storage/' . $this->image)
            : 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=2D3E51&color=FDD500&size=600';
    }
}
