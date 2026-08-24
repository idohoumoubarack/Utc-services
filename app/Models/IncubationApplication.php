<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class IncubationApplication extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'reference',
        'founder_name', 'founder_email', 'founder_phone', 'status', 'team_size',
        'project_name', 'sector', 'problem', 'solution',
        'stage', 'traction', 'needs',
        'pitch_deck_path', 'pitch_deck_name', 'accept_terms', 'terms_accepted_at',
        'status_admin', 'processed_at', 'processed_by', 'admin_notes',
    ];

    protected $casts = [
        'needs' => 'array',
        'accept_terms' => 'boolean',
        'terms_accepted_at' => 'datetime',
        'processed_at' => 'datetime',
    ];

    // ========== SCOPES ==========

    public function scopePending($query)
    {
        return $query->where('status_admin', 'pending');
    }

    public function scopeReviewing($query)
    {
        return $query->where('status_admin', 'reviewing');
    }

    public function scopeInterview($query)
    {
        return $query->where('status_admin', 'interview');
    }

    public function scopeAccepted($query)
    {
        return $query->where('status_admin', 'accepted');
    }

    public function scopeRejected($query)
    {
        return $query->where('status_admin', 'rejected');
    }

    // ========== ACCESSORS ==========

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'student' => 'Étudiant',
            'graduate' => 'Jeune diplômé',
            'professional' => 'Professionnel',
            'other' => 'Autre',
            default => ucfirst($this->status),
        };
    }

    public function getTeamSizeLabelAttribute(): string
    {
        return match($this->team_size) {
            'solo' => 'Solo',
            '2-3' => '2-3 personnes',
            '4+' => '4+ personnes',
            default => $this->team_size,
        };
    }

    public function getSectorLabelAttribute(): string
    {
        return match($this->sector) {
            'fintech' => 'FinTech / Mobile Money',
            'edtech' => 'EdTech / Éducation',
            'agritech' => 'AgriTech / Agriculture',
            'ecommerce' => 'E-commerce / Retail',
            'health' => 'Santé / HealthTech',
            'services' => 'Services / B2B',
            'other' => 'Autre',
            default => ucfirst($this->sector),
        };
    }

    public function getStageLabelAttribute(): string
    {
        return match($this->stage) {
            'idea' => 'Idée',
            'prototype' => 'Prototype',
            'launched' => 'Lancé',
            default => ucfirst($this->stage),
        };
    }

    public function getStatusAdminLabelAttribute(): string
    {
        return match($this->status_admin) {
            'pending' => 'En attente',
            'reviewing' => 'En revue',
            'interview' => 'Entretien planifié',
            'accepted' => 'Acceptée',
            'rejected' => 'Refusée',
            default => ucfirst($this->status_admin),
        };
    }

    public function getStatusAdminColorAttribute(): string
    {
        return match($this->status_admin) {
            'pending' => 'warning',
            'reviewing' => 'info',
            'interview' => 'primary',
            'accepted' => 'success',
            'rejected' => 'danger',
            default => 'gray',
        };
    }

    public function getProcessedByUser(): ?BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function getPitchDeckUrlAttribute(): ?string
    {
        return $this->pitch_deck_path
            ? asset('storage/' . $this->pitch_deck_path)
            : null;
    }

    // ========== GÉNÉRATION DE RÉFÉRENCE ==========

    public static function generateReference(): string
    {
        $year = date('Y');
        do {
            $code = strtoupper(Str::random(6));
            $reference = "SHINE-{$year}-{$code}";
        } while (static::where('reference', $reference)->exists());

        return $reference;
    }

    // ========== BOOT : Auto-génération de la référence ==========

    protected static function booted()
    {
        static::creating(function ($application) {
            if (empty($application->reference)) {
                $application->reference = static::generateReference();
            }
        });
    }
}
