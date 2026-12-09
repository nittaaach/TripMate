<?php

namespace App\Models;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_code',
        'booking_id',
        'payment_type',
        'payment_method',
        'provider_reference',
        'amount',
        'currency',
        'status',
        'paid_at',
        'proof_path',
        'rejection_reason',
        'verified_by',
    ];

    protected function casts(): array
    {
        return [
            'payment_method' => PaymentMethod::class,
            'amount' => 'decimal:2',
            'status' => PaymentStatus::class,
            'paid_at' => 'datetime',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function getFormattedTransactionCodeAttribute(): string
    {
        return $this->transaction_code ?: ('TRX-' . ($this->created_at?->format('Y') ?? date('Y')) . '-' . str_pad((string) $this->id, 5, '0', STR_PAD_LEFT));
    }

    public function getProofUrlAttribute(): ?string
    {
        if ($this->proof_path) {
            return asset('storage/' . $this->proof_path);
        }
        return null;
    }
}
