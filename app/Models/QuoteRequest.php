<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class QuoteRequest extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'company_name', 'contact_name', 'contact_email', 'contact_phone',
        'company_size', 'sector', 'needs', 'budget', 'message', 'accept_terms',
        'status', 'admin_notes',
    ];

    protected $casts = [
        'needs' => 'array',
        'accept_terms' => 'boolean',
    ];

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending' => 'En attente',
            'contacted' => 'Contacté',
            'qualified' => 'Qualifié',
            'closed' => 'Clôturé',
            default => ucfirst($this->status),
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'pending' => 'warning',
            'contacted' => 'info',
            'qualified' => 'success',
            'closed' => 'gray',
            default => 'gray',
        };
    }
}
