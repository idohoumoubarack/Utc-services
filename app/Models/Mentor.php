<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasImage;
use Illuminate\Database\Eloquent\SoftDeletes;

class Mentor extends Model
{
    use HasFactory, SoftDeletes, HasImage;

    protected array $imageFields = [
        'photo' => 'avatar',
    ];


    protected $fillable = [
        'first_name', 'last_name', 'email', 'phone', 'role', 'company',
        'bio', 'category', 'expertise', 'photo',
        'linkedin', 'github', 'twitter', 'website',
        'years_experience', 'program_id', 'is_active', 'is_featured', 'sort_order',
    ];

    protected $casts = [
        'expertise' => 'array',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'years_experience' => 'integer',
    ];

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function getCategoryLabelAttribute(): string
    {
        return match($this->category) {
            'tech' => 'Tech & Développement',
            'business' => 'Business & Stratégie',
            'design' => 'Design & UX/UI',
            'marketing' => 'Marketing & Growth',
            'legal' => 'Juridique',
            'finance' => 'Finance',
            'autre' => 'Autre',
            default => 'Inconnu',
        };
    }

    public function getExpertiseListAttribute(): string
    {
        if (empty($this->expertise)) return '—';
        return implode(', ', $this->expertise);
    }

    public function getSocialLinksCountAttribute(): int
    {
        return count(array_filter([
            $this->linkedin,
            $this->github,
            $this->twitter,
            $this->website,
        ]));
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }



}
