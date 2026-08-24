<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference', 'applicant_type',
        'first_name', 'last_name', 'email', 'phone',
        'child_first_name', 'child_last_name', 'child_birth_date',
        'child_gender', 'child_school_level', 'parent_relationship',
        'program_id', 'preferred_schedule', 'experience_level',
        'motivation', 'how_did_you_hear', 'allergies', 'medical_notes',
        'status', 'admin_notes', 'processed_at', 'processed_by',
    ];

    protected $casts = [
        'child_birth_date' => 'date',
        'processed_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Registration $reg) {
            if (empty($reg->reference)) {
                $reg->reference = 'REG-' . strtoupper(substr(md5(uniqid()), 0, 8));
            }
        });
    }

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function processedByAdmin()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function getChildFullNameAttribute(): ?string
    {
        if ($this->child_first_name && $this->child_last_name) {
            return "{$this->child_first_name} {$this->child_last_name}";
        }
        return null;
    }

    public function getChildAgeAttribute(): ?int
    {
        if (!$this->child_birth_date) return null;
        return $this->child_birth_date->age;
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'pending' => 'gray',
            'reviewing' => 'info',
            'accepted' => 'success',
            'rejected' => 'danger',
            'waitlisted' => 'warning',
            default => 'gray',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending' => 'En attente',
            'reviewing' => 'En examen',
            'accepted' => 'Acceptée',
            'rejected' => 'Refusée',
            'waitlisted' => 'Liste d\'attente',
            default => 'Inconnu',
        };
    }
}
