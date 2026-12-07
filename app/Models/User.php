<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const STAFF_PERMISSIONS = [
        'manage_bookings' => [
            'label' => 'Kelola Booking',
            'group' => 'Operasional',
            'icon' => 'calendar_month',
            'description' => 'Melihat daftar booking, detail penyewa, dan memperbarui status reservasi.',
        ],
        'manage_payments' => [
            'label' => 'Kelola Keuangan & Pembayaran',
            'group' => 'Keuangan',
            'icon' => 'payments',
            'description' => 'Melihat ringkasan pendapatan serta memverifikasi atau menolak bukti pembayaran.',
        ],
        'manage_maintenance' => [
            'label' => 'Jadwal Maintenance',
            'group' => 'Operasional',
            'icon' => 'build',
            'description' => 'Membuat, memperbarui, dan menyelesaikan jadwal perawatan rutin unit.',
        ],
        'manage_vehicles' => [
            'label' => 'Kelola Armada Kendaraan',
            'group' => 'Master Data',
            'icon' => 'directions_car',
            'description' => 'Menambah unit mobil baru, mengubah spesifikasi & tarif, serta mengelola foto armada.',
        ],
        'manage_destinations' => [
            'label' => 'Kelola Destinasi Wisata',
            'group' => 'Master Data',
            'icon' => 'explore',
            'description' => 'Menambah, mengubah, dan menghapus destinasi wisata beserta galeri fotonya.',
        ],
    ];

    public const DEFAULT_STAFF_PERMISSIONS = [
        'manage_bookings',
        'manage_payments',
        'manage_maintenance',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'role',
        'is_active',
        'staff_permissions',
        'avatar_path',
        'nik',
        'birth_date',
        'gender',
        'address',
        'city',
        'province',
        'postal_code',
        'ktp_path',
        'ktp_status',
        'ktp_uploaded_at',
        'ktp_verified_at',
        'sim_number',
        'sim_expiry',
        'sim_path',
        'sim_status',
        'sim_uploaded_at',
        'sim_verified_at',
        'preferred_language',
        'preferred_timezone',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'is_active' => 'boolean',
            'staff_permissions' => 'array',
            'birth_date' => 'date',
            'ktp_uploaded_at' => 'datetime',
            'ktp_verified_at' => 'datetime',
            'sim_expiry' => 'date',
            'sim_uploaded_at' => 'datetime',
            'sim_verified_at' => 'datetime',
        ];
    }

    public function getInitialsAttribute(): string
    {
        $words = preg_split('/\s+/', trim((string) $this->name)) ?: [];
        if (count($words) >= 2) {
            return strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
        }

        return strtoupper(substr((string) $this->name, 0, 2));
    }

    public function getCustomerCodeAttribute(): string
    {
        return 'TM-' . str_pad((string) $this->id, 5, '0', STR_PAD_LEFT);
    }

    public function isIdentityVerified(): bool
    {
        return $this->ktp_status === 'verified' && $this->sim_status === 'verified';
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    public function isStaff(): bool
    {
        return $this->role === UserRole::Staff;
    }

    public function isCustomer(): bool
    {
        return $this->role === UserRole::Customer;
    }

    /**
     * Return the effective operational permission keys for the user.
     *
     * @return list<string>
     */
    public function resolvedPermissions(): array
    {
        if ($this->isAdmin()) {
            return array_keys(self::STAFF_PERMISSIONS);
        }

        if (! $this->isStaff() || $this->is_active === false) {
            return [];
        }

        $configured = $this->staff_permissions === null
            ? self::DEFAULT_STAFF_PERMISSIONS
            : (is_array($this->staff_permissions) ? $this->staff_permissions : []);

        $validKeys = array_keys(self::STAFF_PERMISSIONS);

        return array_values(array_intersect($validKeys, $configured));
    }

    public function hasPermission(string $permission): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        return in_array($permission, $this->resolvedPermissions(), true);
    }

    public function vacationPlans(): HasMany
    {
        return $this->hasMany(VacationPlan::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}
