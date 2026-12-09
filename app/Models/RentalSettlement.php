<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RentalSettlement extends Model
{
    use HasFactory;

    protected $fillable = [
        'settlement_code',
        'booking_id',
        'deposit_paid',
        'late_fee',
        'damage_fee',
        'other_fee',
        'total_deduction',
        'refund_amount',
        'additional_charge',
        'type',
        'status',
        'processed_by',
        'processed_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'deposit_paid' => 'decimal:2',
            'late_fee' => 'decimal:2',
            'damage_fee' => 'decimal:2',
            'other_fee' => 'decimal:2',
            'total_deduction' => 'decimal:2',
            'refund_amount' => 'decimal:2',
            'additional_charge' => 'decimal:2',
            'processed_at' => 'datetime',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'approved' => 'Disetujui',
            'refunded' => 'Refund Selesai',
            'billed' => 'Tagihan Dikirim',
            default => 'Menunggu Proses',
        };
    }
}
