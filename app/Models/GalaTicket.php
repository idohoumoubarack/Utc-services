<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GalaTicket extends Model
{
    use HasFactory;

    public const PRICES = [
        'standard' => 5000,
        'vip' => 10000,
    ];

    public const LABELS = [
        'standard' => 'Standard',
        'vip' => 'VIP',
    ];

    protected $fillable = [
        'reference', 'first_name', 'last_name', 'phone', 'email',
        'ticket_type', 'quantity', 'unit_price', 'total_price',
        'profile', 'promo', 'message', 'status',
        'email_sent_at', 'picked_up_at',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'integer',
        'total_price' => 'integer',
        'email_sent_at' => 'datetime',
        'picked_up_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (GalaTicket $ticket) {
            if (empty($ticket->reference)) {
                $ticket->reference = 'GALA-26-' . strtoupper(substr(md5(uniqid('', true)), 0, 5));
            }
        });
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    public function getTicketLabelAttribute(): string
    {
        return self::LABELS[$this->ticket_type] ?? ucfirst($this->ticket_type);
    }

    public function getTotalFcfaAttribute(): string
    {
        return number_format($this->total_price, 0, ',', ' ') . ' FCFA';
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'En attente',
            'confirmed' => 'Confirmé',
            'picked_up' => 'Billet retiré',
            'cancelled' => 'Annulé',
            default => ucfirst($this->status),
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'confirmed' => 'success',
            'picked_up' => 'info',
            'cancelled' => 'danger',
            default => 'warning',
        };
    }
}
