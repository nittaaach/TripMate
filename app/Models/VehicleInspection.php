<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VehicleInspection extends Model
{
    use HasFactory;

    protected $fillable = [
        'inspection_code',
        'booking_id',
        'vehicle_id',
        'inspector_id',
        'type',
        'inspected_at',
        'overall_condition',
        'status',
        'odometer_km',
        'fuel_level',
        'checklist',
        'estimated_damage_cost',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'inspected_at' => 'datetime',
            'checklist' => 'array',
            'estimated_damage_cost' => 'decimal:2',
            'odometer_km' => 'integer',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function inspector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'inspector_id');
    }

    public function photos(): HasMany
    {
        return $this->hasMany(VehicleInspectionPhoto::class);
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'pre_rental' => 'Pemeriksaan Awal',
            'post_rental' => 'Pemeriksaan Pengembalian',
            default => ucfirst((string) $this->type),
        };
    }

    public function getConditionLabelAttribute(): string
    {
        return match ($this->overall_condition) {
            'good' => 'Baik',
            'attention' => 'Perlu Perhatian',
            'damaged' => 'Rusak',
            default => ucfirst((string) $this->overall_condition),
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'completed' => 'Selesai',
            'needs_action' => 'Butuh Tindak Lanjut',
            default => 'Menunggu',
        };
    }
}
