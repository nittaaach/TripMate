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
            'label' => 'Booking Management',
            'group' => 'Operasional',
            'icon' => 'calendar_month',
            'description' => 'Melihat daftar booking, detail penyewa, menyetujui/menolak, dan memperbarui status reservasi.',
        ],
        'verify_documents' => [
            'label' => 'Verifikasi Dokumen',
            'group' => 'Operasional',
            'icon' => 'verified_user',
            'description' => 'Meninjau, memverifikasi, atau menolak dokumen identitas KTP & SIM pelanggan.',
        ],
        'manage_operations' => [
            'label' => 'Operasional Rental',
            'group' => 'Operasional',
            'icon' => 'car_rental',
            'description' => 'Mengelola proses serah terima unit, pemantauan rental berlangsung, dan pengembalian kendaraan.',
        ],
        'manage_inspections' => [
            'label' => 'Inspeksi & Kerusakan',
            'group' => 'Operasional',
            'icon' => 'fact_check',
            'description' => 'Melakukan pemeriksaan pra/pasca rental, mencatat kerusakan unit, dan estimasi perbaikan.',
        ],
        'manage_maintenance' => [
            'label' => 'Jadwal Maintenance',
            'group' => 'Operasional',
            'icon' => 'build',
            'description' => 'Membuat, memperbarui, dan menyelesaikan jadwal perawatan rutin unit.',
        ],
        'manage_payments' => [
            'label' => 'Manajemen Pembayaran',
            'group' => 'Keuangan',
            'icon' => 'payments',
            'description' => 'Melihat ringkasan pendapatan serta memverifikasi atau menolak bukti pembayaran rental & deposit.',
        ],
        'manage_settlements' => [
            'label' => 'Settlement & Refund',
            'group' => 'Keuangan',
            'icon' => 'currency_exchange',
            'description' => 'Menghitung penyelesaian deposit, potongan denda/kerusakan, dan memproses refund pelanggan.',
        ],
        'view_reports' => [
            'label' => 'Laporan & Analitik',
            'group' => 'Keuangan',
            'icon' => 'bar_chart',
            'description' => 'Melihat statistik pendapatan, performa armada, ringkasan pembayaran, dan mengekspor laporan.',
        ],
        'manage_vehicles' => [
            'label' => 'Manajemen Armada',
            'group' => 'Master Data',
            'icon' => 'directions_car',
            'description' => 'Menambah unit mobil baru, mengubah spesifikasi & tarif, serta mengelola foto armada.',
        ],
        'manage_customers' => [
            'label' => 'Data Pelanggan',
            'group' => 'Master Data',
            'icon' => 'group',
            'description' => 'Melihat profil pelanggan, riwayat penyewaan, serta mengaktifkan/menonaktifkan akun pelanggan.',
        ],
        'manage_destinations' => [
            'label' => 'Destinasi Wisata',
            'group' => 'Master Data',
            'icon' => 'explore',
            'description' => 'Menambah, mengubah, dan menghapus destinasi wisata beserta galeri fotonya.',
        ],
        'manage_messages' => [
            'label' => 'Pesan Pelanggan',
            'group' => 'Layanan',
            'icon' => 'chat',
            'description' => 'Membaca dan membalas percakapan masuk dari pelanggan terkait booking dan rental.',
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
        'staff_code',
        'job_title',
        'department',
        'staff_status',
        'last_active_at',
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
        'ktp_rejection_reason',
        'ktp_uploaded_at',
        'ktp_verified_at',
        'sim_number',
        'sim_expiry',
        'sim_path',
        'sim_status',
        'sim_rejection_reason',
        'sim_uploaded_at',
        'sim_verified_at',
        'documents_verified_by',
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
            'last_active_at' => 'datetime',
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

    public function getStaffCodeFormattedAttribute(): string
    {
        return $this->staff_code ?: ('STF-' . str_pad((string) $this->id, 3, '0', STR_PAD_LEFT));
    }

    public function getAvatarUrlAttribute(): ?string
    {
        return $this->avatar_path ? asset('storage/' . $this->avatar_path) : null;
    }

    public function getEffectiveStaffStatusAttribute(): string
    {
        if ($this->is_active === false) {
            return 'inactive';
        }

        return $this->staff_status ?: 'active';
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
