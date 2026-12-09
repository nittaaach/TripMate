<?php

namespace Database\Seeders;

use App\Enums\BookingStatus;
use App\Enums\MaintenanceStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\UserRole;
use App\Models\AdminActivityLog;
use App\Models\Booking;
use App\Models\Conversation;
use App\Models\Destination;
use App\Models\Message;
use App\Models\Payment;
use App\Models\RentalSettlement;
use App\Models\Review;
use App\Models\SystemSetting;
use App\Models\User;
use App\Models\VacationPlan;
use App\Models\Vehicle;
use App\Models\VehicleInspection;
use App\Models\VehicleMaintenance;
use App\Models\VehicleRecommendation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class OperationalDummySeeder extends Seeder
{
    public function run(): void
    {
        // Only seed vehicles/destinations if empty (respect user instruction)
        if (Destination::count() === 0) {
            $this->call(DestinationSeeder::class);
        }
        if (Vehicle::count() === 0) {
            $this->call(VehicleSeeder::class);
        }

        $admin = User::where('role', UserRole::Admin)->first() ?? User::create([
            'name' => 'Administrator TripMate',
            'email' => 'admin@tripmate.com',
            'password' => Hash::make('password'),
            'phone' => '081200000001',
            'role' => UserRole::Admin,
            'is_active' => true,
            'staff_code' => 'ADM-001',
            'job_title' => 'Senior Ops Manager',
            'department' => 'Hub SCBD Jakarta',
            'staff_status' => 'active',
        ]);

        // 1. Generate realistic dummy preview images in storage/app/public
        $ktpPendingImg = $this->ensureDummyImage('documents/dummy-ktp-pending.png', 'e-KTP PELANGGAN (MENUNGGU VERIFIKASI)', 'NIK: 3174011508940002 - DIMAS PRATAMA', [22, 96, 70]);
        $simPendingImg = $this->ensureDummyImage('documents/dummy-sim-pending.png', 'SIM A METRO JAYA (MENUNGGU VERIFIKASI)', 'NO SIM: 9408-1234-567890 - BERLAKU S/D 2029', [18, 78, 120]);
        $ktpVerifiedImg = $this->ensureDummyImage('documents/dummy-ktp-verified.png', 'e-KTP TERVERIFIKASI - TRIPMATE KYC', 'NIK: 3273015403960004 - SITI NURHALIZA', [24, 122, 91]);
        $simVerifiedImg = $this->ensureDummyImage('documents/dummy-sim-verified.png', 'SIM A TERVERIFIKASI - TRIPMATE KYC', 'NO SIM: 9603-9988-776655 - AKTIF', [24, 122, 91]);
        $simRejectedImg = $this->ensureDummyImage('documents/dummy-sim-rejected.png', 'UPLOAD SIM A (FOTO BURAM / EXPIRED)', 'PERLU UNGGAH ULANG OLEH PELANGGAN', [160, 52, 46]);

        $proofPending1 = $this->ensureDummyImage('payment-proofs/dummy-transfer-pending-1.png', 'BUKTI TRANSFER BCA - MENUNGGU CEK MUTASI', 'NOMINAL: Rp 2.700.000 -> PT TRIPMATE MOBILITAS', [20, 88, 135]);
        $proofPending2 = $this->ensureDummyImage('payment-proofs/dummy-transfer-deposit-1.png', 'BUKTI TRANSFER DEPOSIT ESCROW', 'NOMINAL: Rp 1.000.000 -> REKENING ESCROW TRIPMATE', [146, 88, 14]);
        $proofPaidImg = $this->ensureDummyImage('payment-proofs/dummy-transfer-paid.png', 'BUKTI PEMBAYARAN LUNAS TERVERIFIKASI', 'STATUS: PAID & RECONCILED - TRIPMATE FINANCE', [24, 122, 91]);

        $inspGoodImg = $this->ensureDummyImage('inspections/dummy-insp-good.png', 'FOTO INSPEKSI ARMADA - KONDISI MULUS', 'BODI, BAN, INTERIOR & MESIN: 100% STANDAR QC', [24, 122, 91]);
        $inspDamageImg = $this->ensureDummyImage('inspections/dummy-insp-damage.png', 'TEMUAN KERUSAKAN POST-RENTAL', 'BARET BUMPER DEPAN KIRI - ESTIMASI Rp 450.000', [165, 50, 44]);

        // 2. Seed Staff accounts (if < 6 staff)
        $staffSpecs = [
            [
                'email' => 'siti.verifikasi@tripmate.com',
                'name' => 'Siti Rahmawati',
                'phone' => '081288001102',
                'staff_code' => 'STF-002',
                'job_title' => 'Staff Verifikasi',
                'department' => 'Verifikasi Dokumen',
                'staff_status' => 'active',
                'is_active' => true,
                'staff_permissions' => ['verify_documents', 'manage_customers', 'manage_bookings', 'manage_messages'],
                'last_active_at' => now()->subMinutes(18),
            ],
            [
                'email' => 'andi.inspeksi@tripmate.com',
                'name' => 'Andi Wijaya',
                'phone' => '081288001103',
                'staff_code' => 'STF-003',
                'job_title' => 'Staff Inspeksi',
                'department' => 'Inspeksi Armada',
                'staff_status' => 'active',
                'is_active' => true,
                'staff_permissions' => ['manage_operations', 'manage_inspections', 'manage_maintenance', 'manage_vehicles'],
                'last_active_at' => now()->subHours(2),
            ],
            [
                'email' => 'hendra.finance@tripmate.com',
                'name' => 'Hendra Kusuma',
                'phone' => '081288001104',
                'staff_code' => 'STF-004',
                'job_title' => 'Staff Keuangan',
                'department' => 'Keuangan & Settlement',
                'staff_status' => 'active',
                'is_active' => true,
                'staff_permissions' => ['manage_payments', 'manage_settlements', 'view_reports'],
                'last_active_at' => now()->subMinutes(45),
            ],
            [
                'email' => 'dewi.cs@tripmate.com',
                'name' => 'Dewi Lestari',
                'phone' => '081288001105',
                'staff_code' => 'STF-005',
                'job_title' => 'Customer Service',
                'department' => 'Layanan Pelanggan',
                'staff_status' => 'on_leave',
                'is_active' => true,
                'staff_permissions' => ['manage_bookings', 'manage_customers', 'manage_messages'],
                'last_active_at' => now()->subDays(3),
            ],
            [
                'email' => 'rina.nonaktif@tripmate.com',
                'name' => 'Rina Permata',
                'phone' => '081288001106',
                'staff_code' => 'STF-006',
                'job_title' => 'Staff Operasional',
                'department' => 'Operasional & Serah Terima',
                'staff_status' => 'inactive',
                'is_active' => false,
                'staff_permissions' => ['manage_bookings'],
                'last_active_at' => now()->subDays(14),
            ],
        ];

        $staffUsers = [];
        foreach ($staffSpecs as $sp) {
            $staffUsers[] = User::updateOrCreate(
                ['email' => $sp['email']],
                array_merge($sp, [
                    'password' => Hash::make('password'),
                    'role' => UserRole::Staff,
                ])
            );
        }

        // 3. Seed Customers with complete KYC states (Pending, Verified, Rejected, Inactive)
        $customerSpecs = [
            [
                'email' => 'dimas.pratama@gmail.com',
                'name' => 'Dimas Pratama',
                'phone' => '081380001001',
                'nik' => '3174011508940002',
                'city' => 'Jakarta Selatan',
                'province' => 'DKI Jakarta',
                'ktp_path' => $ktpPendingImg,
                'ktp_status' => 'pending',
                'ktp_uploaded_at' => now()->subHours(3),
                'sim_number' => '94081234567890',
                'sim_expiry' => now()->addYears(3)->toDateString(),
                'sim_path' => $simPendingImg,
                'sim_status' => 'pending',
                'sim_uploaded_at' => now()->subHours(3),
                'is_active' => true,
            ],
            [
                'email' => 'siti.nurhaliza@gmail.com',
                'name' => 'Siti Nurhaliza',
                'phone' => '081380001002',
                'nik' => '3273015403960004',
                'city' => 'Kota Bandung',
                'province' => 'Jawa Barat',
                'ktp_path' => $ktpVerifiedImg,
                'ktp_status' => 'verified',
                'ktp_uploaded_at' => now()->subDays(10),
                'ktp_verified_at' => now()->subDays(9),
                'sim_number' => '96039988776655',
                'sim_expiry' => now()->addYears(4)->toDateString(),
                'sim_path' => $simVerifiedImg,
                'sim_status' => 'verified',
                'sim_uploaded_at' => now()->subDays(10),
                'sim_verified_at' => now()->subDays(9),
                'documents_verified_by' => $admin->id,
                'is_active' => true,
            ],
            [
                'email' => 'hendro.wijaya@gmail.com',
                'name' => 'Hendro Wijaya',
                'phone' => '081380001003',
                'nik' => '3471011205910001',
                'city' => 'Kota Yogyakarta',
                'province' => 'DI Yogyakarta',
                'ktp_path' => $ktpVerifiedImg,
                'ktp_status' => 'verified',
                'ktp_uploaded_at' => now()->subDays(20),
                'ktp_verified_at' => now()->subDays(19),
                'sim_number' => '91054433221100',
                'sim_expiry' => now()->addYears(2)->toDateString(),
                'sim_path' => $simVerifiedImg,
                'sim_status' => 'verified',
                'sim_uploaded_at' => now()->subDays(20),
                'sim_verified_at' => now()->subDays(19),
                'documents_verified_by' => $admin->id,
                'is_active' => true,
            ],
            [
                'email' => 'rina.gunawan@gmail.com',
                'name' => 'Rina Gunawan',
                'phone' => '081380001004',
                'nik' => '3578016211950008',
                'city' => 'Kota Surabaya',
                'province' => 'Jawa Timur',
                'ktp_path' => $ktpPendingImg,
                'ktp_status' => 'pending',
                'ktp_uploaded_at' => now()->subHours(5),
                'sim_number' => '95117766554433',
                'sim_expiry' => now()->subMonths(1)->toDateString(),
                'sim_path' => $simRejectedImg,
                'sim_status' => 'rejected',
                'sim_rejection_reason' => 'Masa berlaku SIM A telah habis, mohon unggah SIM A terbaru.',
                'sim_uploaded_at' => now()->subDays(2),
                'is_active' => true,
            ],
            [
                'email' => 'aditya.pratama@gmail.com',
                'name' => 'Aditya Pratama',
                'phone' => '081380001005',
                'nik' => '5171010904900003',
                'city' => 'Kota Denpasar',
                'province' => 'Bali',
                'ktp_path' => $ktpVerifiedImg,
                'ktp_status' => 'verified',
                'ktp_uploaded_at' => now()->subDays(30),
                'ktp_verified_at' => now()->subDays(29),
                'sim_number' => '90041122334455',
                'sim_expiry' => now()->addYears(3)->toDateString(),
                'sim_path' => $simVerifiedImg,
                'sim_status' => 'verified',
                'sim_uploaded_at' => now()->subDays(30),
                'sim_verified_at' => now()->subDays(29),
                'documents_verified_by' => $admin->id,
                'is_active' => true,
            ],
            [
                'email' => 'farhan.akbar@gmail.com',
                'name' => 'Farhan Akbar',
                'phone' => '081380001006',
                'nik' => '3171012207980009',
                'city' => 'Jakarta Pusat',
                'province' => 'DKI Jakarta',
                'ktp_status' => 'unverified',
                'sim_status' => 'unverified',
                'is_active' => false,
            ],
        ];

        $custMap = [];
        foreach ($customerSpecs as $cs) {
            $custMap[$cs['email']] = User::updateOrCreate(
                ['email' => $cs['email']],
                array_merge($cs, [
                    'password' => Hash::make('password'),
                    'role' => UserRole::Customer,
                ])
            );
        }

        // Also enrich existing budi@gmail.com with pending KTP if still unverified so Budi has live doc test too
        $budi = User::where('email', 'budi@gmail.com')->first();
        if ($budi && ! $budi->ktp_path) {
            $budi->update([
                'nik' => '3471021807930005',
                'ktp_path' => $ktpVerifiedImg,
                'ktp_status' => 'verified',
                'ktp_uploaded_at' => now()->subDays(4),
                'ktp_verified_at' => now()->subDays(3),
                'sim_number' => '93078899001122',
                'sim_expiry' => now()->addYears(2)->toDateString(),
                'sim_path' => $simPendingImg,
                'sim_status' => 'pending',
                'sim_uploaded_at' => now()->subHours(6),
            ]);
        }

        $vehicles = Vehicle::orderBy('id')->get();
        $destinations = Destination::orderBy('id')->get();
        if ($vehicles->isEmpty()) {
            return;
        }
        $pickVehicle = fn (int $idx): Vehicle => $vehicles[$idx % $vehicles->count()];

        // 4. Vacation Plans (only add if < 4)
        if (VacationPlan::count() < 4 && $destinations->isNotEmpty()) {
            $vp1 = VacationPlan::firstOrCreate(
                ['user_id' => $custMap['siti.nurhaliza@gmail.com']->id, 'start_date' => now()->addDays(5)->toDateString()],
                [
                    'destination_id' => $destinations[0]->id,
                    'origin_address' => 'Pasteur, Kota Bandung',
                    'origin_latitude' => -6.8906,
                    'origin_longitude' => 107.5969,
                    'end_date' => now()->addDays(8)->toDateString(),
                    'passenger_count' => 6,
                    'luggage_level' => 'heavy',
                    'trip_type' => 'round_trip',
                    'estimated_distance_km' => 640,
                    'budget_per_day' => 1300000,
                    'needs_driver' => false,
                    'status' => 'recommended',
                ]
            );

            if ($vp1->recommendations()->count() === 0) {
                VehicleRecommendation::create([
                    'vacation_plan_id' => $vp1->id,
                    'vehicle_id' => $pickVehicle(2)->id,
                    'rank_position' => 1,
                    'match_score' => 95.5,
                    'distance_fit_score' => 92,
                    'capacity_fit_score' => 98,
                    'terrain_fit_score' => 100,
                    'budget_fit_score' => 92,
                    'recommendation_reason' => 'SUV 4x4 tangguh dengan kapasitas 7 kursi sangat ideal untuk medan Bromo.',
                    'is_selected' => true,
                    'algorithm_version' => 'v1.0-rule-based',
                ]);
            }
        }

        // 5. Bookings across ALL statuses (Pending, Confirmed, Ongoing, Completed, Cancelled)
        $bookingSpecs = [
            // PENDING 1 (Setujui / Tolak + Pending Payment Verification)
            [
                'booking_code' => 'BKG-2026-00101',
                'user' => $custMap['dimas.pratama@gmail.com'],
                'vehicle' => $pickVehicle(1),
                'pickup_datetime' => now()->addDays(2)->setTime(8, 0),
                'return_datetime' => now()->addDays(4)->setTime(18, 0),
                'pickup_address' => 'Pacific Century Place, SCBD Kav. 52-53, Jakarta Selatan',
                'pickup_province_id' => '31',
                'pickup_regency_id' => '3174',
                'pickup_latitude' => -6.2253,
                'pickup_longitude' => 106.8097,
                'rental_days' => 2,
                'status' => BookingStatus::Pending,
                'created_at' => now()->subHours(2),
            ],
            // PENDING 2
            [
                'booking_code' => 'BKG-2026-00102',
                'user' => $custMap['rina.gunawan@gmail.com'],
                'vehicle' => $pickVehicle(7),
                'pickup_datetime' => now()->addDays(3)->setTime(9, 0),
                'return_datetime' => now()->addDays(6)->setTime(17, 0),
                'pickup_address' => 'Jl. Gubeng Pojok No. 12, Kota Surabaya',
                'pickup_province_id' => '35',
                'pickup_regency_id' => '3578',
                'pickup_latitude' => -7.2654,
                'pickup_longitude' => 112.7521,
                'rental_days' => 3,
                'status' => BookingStatus::Pending,
                'created_at' => now()->subHours(4),
            ],
            // PENDING 3
            [
                'booking_code' => 'BKG-2026-00103',
                'user' => $custMap['siti.nurhaliza@gmail.com'],
                'vehicle' => $pickVehicle(0),
                'pickup_datetime' => now()->addDays(4)->setTime(7, 30),
                'return_datetime' => now()->addDays(6)->setTime(19, 0),
                'pickup_address' => 'Jl. Ir. H. Juanda (Dago) No. 88, Kota Bandung',
                'pickup_province_id' => '32',
                'pickup_regency_id' => '3273',
                'pickup_latitude' => -6.8938,
                'pickup_longitude' => 107.6131,
                'rental_days' => 2,
                'status' => BookingStatus::Pending,
                'created_at' => now()->subHours(6),
            ],
            // CONFIRMED 1 (Ready for Serah Terima in Operasional Rental)
            [
                'booking_code' => 'BKG-2026-00104',
                'user' => $custMap['siti.nurhaliza@gmail.com'],
                'vehicle' => $pickVehicle(2),
                'pickup_datetime' => now()->addHours(5),
                'return_datetime' => now()->addDays(3)->setTime(18, 0),
                'pickup_address' => 'Stasiun Bandung Pintu Utara, Kota Bandung',
                'pickup_province_id' => '32',
                'pickup_regency_id' => '3273',
                'pickup_latitude' => -6.9126,
                'pickup_longitude' => 107.6024,
                'rental_days' => 3,
                'status' => BookingStatus::Confirmed,
                'created_at' => now()->subDays(1),
            ],
            // CONFIRMED 2 (Ready for Serah Terima)
            [
                'booking_code' => 'BKG-2026-00105',
                'user' => $custMap['hendro.wijaya@gmail.com'],
                'vehicle' => $pickVehicle(5),
                'pickup_datetime' => now()->addDays(1)->setTime(8, 0),
                'return_datetime' => now()->addDays(4)->setTime(18, 0),
                'pickup_address' => 'Hotel Tentrem, Jl. P. Mangkubumi, Kota Yogyakarta',
                'pickup_province_id' => '34',
                'pickup_regency_id' => '3471',
                'pickup_latitude' => -7.7741,
                'pickup_longitude' => 110.3683,
                'rental_days' => 3,
                'status' => BookingStatus::Confirmed,
                'created_at' => now()->subDays(2),
            ],
            // ONGOING 1 (Active on Road -> Proses Kembali & Map Monitoring)
            [
                'booking_code' => 'BKG-2026-00106',
                'user' => $custMap['aditya.pratama@gmail.com'],
                'vehicle' => $pickVehicle(6),
                'pickup_datetime' => now()->subDays(2)->setTime(9, 0),
                'return_datetime' => now()->addDays(1)->setTime(17, 0),
                'pickup_address' => 'Beachwalk Seminyak / Kuta, Kabupaten Badung, Bali',
                'pickup_province_id' => '51',
                'pickup_regency_id' => '5103',
                'pickup_latitude' => -8.7173,
                'pickup_longitude' => 115.1686,
                'rental_days' => 3,
                'status' => BookingStatus::Ongoing,
                'handover_at' => now()->subDays(2)->setTime(9, 15),
                'handover_by' => $admin->id,
                'odometer_start' => 18420,
                'fuel_level_start' => 'Full (100%)',
                'handover_notes' => 'STNK asli, kunci cadangan, dan e-Toll diserahkan lengkap.',
                'created_at' => now()->subDays(3),
            ],
            // ONGOING 2 (Slightly Overdue -> triggers Overdue KPI in Operasional Rental!)
            [
                'booking_code' => 'BKG-2026-00107',
                'user' => $custMap['hendro.wijaya@gmail.com'],
                'vehicle' => $pickVehicle(3),
                'pickup_datetime' => now()->subDays(3)->setTime(8, 0),
                'return_datetime' => now()->subHours(4),
                'pickup_address' => 'Kawasan Malioboro, Gedongtengen, Kota Yogyakarta',
                'pickup_province_id' => '34',
                'pickup_regency_id' => '3471',
                'pickup_latitude' => -7.7926,
                'pickup_longitude' => 110.3658,
                'rental_days' => 3,
                'status' => BookingStatus::Ongoing,
                'handover_at' => now()->subDays(3)->setTime(8, 10),
                'handover_by' => $admin->id,
                'odometer_start' => 31200,
                'fuel_level_start' => 'Full (100%)',
                'created_at' => now()->subDays(4),
            ],
            // COMPLETED 1 (Last month -> Revenue Trend, Damage Inspection & Additional Charge Settlement)
            [
                'booking_code' => 'BKG-2026-00091',
                'user' => $custMap['aditya.pratama@gmail.com'],
                'vehicle' => $pickVehicle(2),
                'pickup_datetime' => now()->subMonth()->startOfMonth()->addDays(5),
                'return_datetime' => now()->subMonth()->startOfMonth()->addDays(9),
                'pickup_address' => 'Bandara Internasional Ngurah Rai, Badung, Bali',
                'pickup_province_id' => '51',
                'pickup_regency_id' => '5103',
                'pickup_latitude' => -8.7467,
                'pickup_longitude' => 115.1668,
                'rental_days' => 4,
                'status' => BookingStatus::Completed,
                'handover_at' => now()->subMonth()->startOfMonth()->addDays(5),
                'returned_at' => now()->subMonth()->startOfMonth()->addDays(9),
                'handover_by' => $admin->id,
                'odometer_start' => 22100,
                'odometer_end' => 22780,
                'fuel_level_start' => 'Full (100%)',
                'fuel_level_end' => '3/4 (75%)',
                'created_at' => now()->subMonth()->startOfMonth()->addDays(4),
            ],
            // COMPLETED 2 (2 months ago -> Revenue Trend, Clean Inspection, Pending Refund Settlement & Review)
            [
                'booking_code' => 'BKG-2026-00082',
                'user' => $custMap['siti.nurhaliza@gmail.com'],
                'vehicle' => $pickVehicle(1),
                'pickup_datetime' => now()->subMonths(2)->startOfMonth()->addDays(10),
                'return_datetime' => now()->subMonths(2)->startOfMonth()->addDays(13),
                'pickup_address' => 'Gedung Sate, Jl. Diponegoro, Kota Bandung',
                'pickup_province_id' => '32',
                'pickup_regency_id' => '3273',
                'pickup_latitude' => -6.9025,
                'pickup_longitude' => 107.6188,
                'rental_days' => 3,
                'status' => BookingStatus::Completed,
                'handover_at' => now()->subMonths(2)->startOfMonth()->addDays(10),
                'returned_at' => now()->subMonths(2)->startOfMonth()->addDays(13),
                'handover_by' => $admin->id,
                'odometer_start' => 9800,
                'odometer_end' => 10340,
                'fuel_level_start' => 'Full (100%)',
                'fuel_level_end' => 'Full (100%)',
                'created_at' => now()->subMonths(2)->startOfMonth()->addDays(8),
            ],
            // COMPLETED 3 (3 months ago -> Historical Revenue Chart)
            [
                'booking_code' => 'BKG-2026-00074',
                'user' => $custMap['hendro.wijaya@gmail.com'],
                'vehicle' => $pickVehicle(4),
                'pickup_datetime' => now()->subMonths(3)->startOfMonth()->addDays(12),
                'return_datetime' => now()->subMonths(3)->startOfMonth()->addDays(15),
                'pickup_address' => 'Simpang Lima, Kota Semarang',
                'pickup_province_id' => '33',
                'pickup_regency_id' => '3374',
                'pickup_latitude' => -6.9904,
                'pickup_longitude' => 110.4229,
                'rental_days' => 3,
                'status' => BookingStatus::Completed,
                'handover_at' => now()->subMonths(3)->startOfMonth()->addDays(12),
                'returned_at' => now()->subMonths(3)->startOfMonth()->addDays(15),
                'handover_by' => $admin->id,
                'created_at' => now()->subMonths(3)->startOfMonth()->addDays(10),
            ],
            // CANCELLED 1
            [
                'booking_code' => 'BKG-2026-00095',
                'user' => $custMap['rina.gunawan@gmail.com'],
                'vehicle' => $pickVehicle(0),
                'pickup_datetime' => now()->subDays(6)->setTime(9, 0),
                'return_datetime' => now()->subDays(4)->setTime(18, 0),
                'pickup_address' => 'Jl. Pemuda No. 40, Kota Surabaya',
                'pickup_province_id' => '35',
                'pickup_regency_id' => '3578',
                'pickup_latitude' => -7.2647,
                'pickup_longitude' => 112.7468,
                'rental_days' => 2,
                'status' => BookingStatus::Cancelled,
                'rejection_reason' => 'Dokumen SIM A pelanggan sudah kedaluwarsa saat verifikasi pra-rental.',
                'created_at' => now()->subDays(7),
            ],
        ];

        $bookingsByCode = [];
        foreach ($bookingSpecs as $bs) {
            /** @var Vehicle $veh */
            $veh = $bs['vehicle'];
            $days = (float) $bs['rental_days'];
            $rate = (float) $veh->daily_rate;
            $subtotal = $days * $rate;
            $deposit = (float) $veh->deposit_amount;
            $total = $subtotal + $deposit;

            $booking = Booking::updateOrCreate(
                ['booking_code' => $bs['booking_code']],
                [
                    'user_id' => $bs['user']->id,
                    'vehicle_id' => $veh->id,
                    'pickup_datetime' => $bs['pickup_datetime'],
                    'return_datetime' => $bs['return_datetime'],
                    'pickup_address' => $bs['pickup_address'],
                    'return_address' => $bs['pickup_address'],
                    'pickup_province_id' => $bs['pickup_province_id'] ?? null,
                    'pickup_regency_id' => $bs['pickup_regency_id'] ?? null,
                    'pickup_latitude' => $bs['pickup_latitude'] ?? null,
                    'pickup_longitude' => $bs['pickup_longitude'] ?? null,
                    'return_province_id' => $bs['pickup_province_id'] ?? null,
                    'return_regency_id' => $bs['pickup_regency_id'] ?? null,
                    'return_latitude' => $bs['pickup_latitude'] ?? null,
                    'return_longitude' => $bs['pickup_longitude'] ?? null,
                    'rental_days' => $days,
                    'daily_rate_snapshot' => $rate,
                    'subtotal' => $subtotal,
                    'discount_amount' => 0,
                    'additional_fee' => 0,
                    'deposit_amount' => $deposit,
                    'total_amount' => $total,
                    'status' => $bs['status'],
                    'handover_at' => $bs['handover_at'] ?? null,
                    'returned_at' => $bs['returned_at'] ?? null,
                    'handover_by' => $bs['handover_by'] ?? null,
                    'handover_notes' => $bs['handover_notes'] ?? null,
                    'odometer_start' => $bs['odometer_start'] ?? null,
                    'odometer_end' => $bs['odometer_end'] ?? null,
                    'fuel_level_start' => $bs['fuel_level_start'] ?? null,
                    'fuel_level_end' => $bs['fuel_level_end'] ?? null,
                    'rejection_reason' => $bs['rejection_reason'] ?? null,
                ]
            );
            $booking->forceFill(['created_at' => $bs['created_at'], 'updated_at' => $bs['created_at']])->saveQuietly();
            $bookingsByCode[$bs['booking_code']] = $booking;
        }

        // 6. Payments (Pending Rental, Pending Deposit, Paid Rental, Paid Deposit, Failed, Refunded)
        $paymentSpecs = [
            [
                'transaction_code' => 'TRX-2026-00801',
                'booking' => $bookingsByCode['BKG-2026-00101'],
                'payment_type' => 'rental',
                'payment_method' => PaymentMethod::BankTransfer,
                'amount' => $bookingsByCode['BKG-2026-00101']->subtotal,
                'status' => PaymentStatus::Pending,
                'proof_path' => $proofPending1,
                'paid_at' => now()->subHours(1),
                'created_at' => now()->subHours(1),
            ],
            [
                'transaction_code' => 'TRX-2026-00802',
                'booking' => $bookingsByCode['BKG-2026-00101'],
                'payment_type' => 'deposit',
                'payment_method' => PaymentMethod::BankTransfer,
                'amount' => $bookingsByCode['BKG-2026-00101']->deposit_amount,
                'status' => PaymentStatus::Pending,
                'proof_path' => $proofPending2,
                'paid_at' => now()->subMinutes(50),
                'created_at' => now()->subMinutes(50),
            ],
            [
                'transaction_code' => 'TRX-2026-00803',
                'booking' => $bookingsByCode['BKG-2026-00102'],
                'payment_type' => 'rental',
                'payment_method' => PaymentMethod::EWallet,
                'amount' => $bookingsByCode['BKG-2026-00102']->total_amount,
                'status' => PaymentStatus::Pending,
                'proof_path' => $proofPending1,
                'paid_at' => now()->subHours(3),
                'created_at' => now()->subHours(3),
            ],
            [
                'transaction_code' => 'TRX-2026-00804',
                'booking' => $bookingsByCode['BKG-2026-00104'],
                'payment_type' => 'rental',
                'payment_method' => PaymentMethod::BankTransfer,
                'amount' => $bookingsByCode['BKG-2026-00104']->subtotal,
                'status' => PaymentStatus::Paid,
                'proof_path' => $proofPaidImg,
                'verified_by' => $admin->id,
                'paid_at' => now()->subDays(1),
                'created_at' => now()->subDays(1),
            ],
            [
                'transaction_code' => 'TRX-2026-00805',
                'booking' => $bookingsByCode['BKG-2026-00104'],
                'payment_type' => 'deposit',
                'payment_method' => PaymentMethod::BankTransfer,
                'amount' => $bookingsByCode['BKG-2026-00104']->deposit_amount,
                'status' => PaymentStatus::Paid,
                'proof_path' => $proofPaidImg,
                'verified_by' => $admin->id,
                'paid_at' => now()->subDays(1),
                'created_at' => now()->subDays(1),
            ],
            [
                'transaction_code' => 'TRX-2026-00806',
                'booking' => $bookingsByCode['BKG-2026-00105'],
                'payment_type' => 'rental',
                'payment_method' => PaymentMethod::BankTransfer,
                'amount' => $bookingsByCode['BKG-2026-00105']->total_amount,
                'status' => PaymentStatus::Paid,
                'proof_path' => $proofPaidImg,
                'verified_by' => $admin->id,
                'paid_at' => now()->subDays(2),
                'created_at' => now()->subDays(2),
            ],
            [
                'transaction_code' => 'TRX-2026-00807',
                'booking' => $bookingsByCode['BKG-2026-00106'],
                'payment_type' => 'rental',
                'payment_method' => PaymentMethod::EWallet,
                'amount' => $bookingsByCode['BKG-2026-00106']->total_amount,
                'status' => PaymentStatus::Paid,
                'proof_path' => $proofPaidImg,
                'verified_by' => $admin->id,
                'paid_at' => now()->subDays(3),
                'created_at' => now()->subDays(3),
            ],
            [
                'transaction_code' => 'TRX-2026-00808',
                'booking' => $bookingsByCode['BKG-2026-00091'],
                'payment_type' => 'rental',
                'payment_method' => PaymentMethod::BankTransfer,
                'amount' => $bookingsByCode['BKG-2026-00091']->total_amount,
                'status' => PaymentStatus::Paid,
                'proof_path' => $proofPaidImg,
                'verified_by' => $admin->id,
                'paid_at' => now()->subMonth()->startOfMonth()->addDays(4),
                'created_at' => now()->subMonth()->startOfMonth()->addDays(4),
            ],
            [
                'transaction_code' => 'TRX-2026-00809',
                'booking' => $bookingsByCode['BKG-2026-00082'],
                'payment_type' => 'rental',
                'payment_method' => PaymentMethod::BankTransfer,
                'amount' => $bookingsByCode['BKG-2026-00082']->subtotal,
                'status' => PaymentStatus::Paid,
                'proof_path' => $proofPaidImg,
                'verified_by' => $admin->id,
                'paid_at' => now()->subMonths(2)->startOfMonth()->addDays(8),
                'created_at' => now()->subMonths(2)->startOfMonth()->addDays(8),
            ],
            [
                'transaction_code' => 'TRX-2026-00810',
                'booking' => $bookingsByCode['BKG-2026-00082'],
                'payment_type' => 'deposit',
                'payment_method' => PaymentMethod::BankTransfer,
                'amount' => $bookingsByCode['BKG-2026-00082']->deposit_amount,
                'status' => PaymentStatus::Refunded,
                'proof_path' => $proofPaidImg,
                'verified_by' => $admin->id,
                'paid_at' => now()->subMonths(2)->startOfMonth()->addDays(8),
                'created_at' => now()->subMonths(2)->startOfMonth()->addDays(8),
            ],
            [
                'transaction_code' => 'TRX-2026-00811',
                'booking' => $bookingsByCode['BKG-2026-00074'],
                'payment_type' => 'rental',
                'payment_method' => PaymentMethod::BankTransfer,
                'amount' => $bookingsByCode['BKG-2026-00074']->total_amount,
                'status' => PaymentStatus::Paid,
                'proof_path' => $proofPaidImg,
                'verified_by' => $admin->id,
                'paid_at' => now()->subMonths(3)->startOfMonth()->addDays(10),
                'created_at' => now()->subMonths(3)->startOfMonth()->addDays(10),
            ],
            [
                'transaction_code' => 'TRX-2026-00812',
                'booking' => $bookingsByCode['BKG-2026-00095'],
                'payment_type' => 'rental',
                'payment_method' => PaymentMethod::BankTransfer,
                'amount' => $bookingsByCode['BKG-2026-00095']->subtotal,
                'status' => PaymentStatus::Failed,
                'proof_path' => $proofPending1,
                'rejection_reason' => 'Nominal transfer kurang dari nilai invoice dan bukti tidak terbaca.',
                'verified_by' => $admin->id,
                'paid_at' => now()->subDays(7),
                'created_at' => now()->subDays(7),
            ],
        ];

        foreach ($paymentSpecs as $ps) {
            $pay = Payment::updateOrCreate(
                ['transaction_code' => $ps['transaction_code']],
                [
                    'booking_id' => $ps['booking']->id,
                    'payment_type' => $ps['payment_type'],
                    'payment_method' => $ps['payment_method'],
                    'amount' => $ps['amount'],
                    'currency' => 'IDR',
                    'status' => $ps['status'],
                    'paid_at' => $ps['paid_at'],
                    'proof_path' => $ps['proof_path'],
                    'rejection_reason' => $ps['rejection_reason'] ?? null,
                    'verified_by' => $ps['verified_by'] ?? null,
                ]
            );
            $pay->forceFill(['created_at' => $ps['created_at'], 'updated_at' => $ps['created_at']])->saveQuietly();
        }

        // 7. Vehicle Maintenance (only if empty)
        if (VehicleMaintenance::count() === 0) {
            $maintSpecs = [
                [
                    'vehicle_id' => $pickVehicle(0)->id,
                    'start_datetime' => now()->addDays(3)->setTime(8, 0),
                    'end_datetime' => now()->addDays(3)->setTime(16, 0),
                    'description' => 'Servis berkala 20.000 km, penggantian oli sintetis, filter udara, dan spooring balancing.',
                    'status' => MaintenanceStatus::Scheduled,
                ],
                [
                    'vehicle_id' => $pickVehicle(4)->id,
                    'start_datetime' => now()->subHours(5),
                    'end_datetime' => now()->addHours(18),
                    'description' => 'Pengecekan sistem pengereman, kampas rem depan-belakang, dan kalibrasi AC kabin.',
                    'status' => MaintenanceStatus::InProgress,
                ],
                [
                    'vehicle_id' => $pickVehicle(2)->id,
                    'start_datetime' => now()->subDays(12)->setTime(9, 0),
                    'end_datetime' => now()->subDays(11)->setTime(17, 0),
                    'description' => 'Inspeksi kaki-kaki 4x4 pasca ekspedisi Bromo & penggantian ban depan.',
                    'status' => MaintenanceStatus::Completed,
                ],
                [
                    'vehicle_id' => $pickVehicle(7)->id,
                    'start_datetime' => now()->addDays(7)->setTime(10, 0),
                    'end_datetime' => now()->addDays(7)->setTime(15, 0),
                    'description' => 'Diagnostik baterai HV, pembaruan firmware BMS, dan pengecekan tekanan ban EV.',
                    'status' => MaintenanceStatus::Scheduled,
                ],
            ];
            foreach ($maintSpecs as $ms) {
                VehicleMaintenance::create($ms);
            }
        }

        // 8. Vehicle Inspections & Photos (Pre-Rental & Post-Rental: Good, Attention, Damaged)
        $defaultChecklistGood = [
            'exterior_body' => 'Baik',
            'tires_wheels' => 'Baik',
            'interior_cabin' => 'Baik',
            'engine_fluids' => 'Baik',
            'lights_electronics' => 'Baik',
            'documents_tools' => 'Baik',
        ];
        $inspectionSpecs = [
            [
                'inspection_code' => 'INS-2026-00001',
                'booking' => $bookingsByCode['BKG-2026-00104'],
                'type' => 'pre_rental',
                'overall_condition' => 'good',
                'status' => 'completed',
                'odometer_km' => 14500,
                'fuel_level' => 'Full (100%)',
                'checklist' => $defaultChecklistGood,
                'estimated_damage_cost' => 0,
                'notes' => 'Unit lulus QC 150 titik, siap diserahkan ke Siti Nurhaliza.',
                'photo' => $inspGoodImg,
                'inspected_at' => now()->subHours(2),
            ],
            [
                'inspection_code' => 'INS-2026-00002',
                'booking' => $bookingsByCode['BKG-2026-00106'],
                'type' => 'pre_rental',
                'overall_condition' => 'good',
                'status' => 'completed',
                'odometer_km' => 18420,
                'fuel_level' => 'Full (100%)',
                'checklist' => $defaultChecklistGood,
                'estimated_damage_cost' => 0,
                'notes' => 'Kondisi eksterior dan interior prima sebelum serah terima di Bali.',
                'photo' => $inspGoodImg,
                'inspected_at' => now()->subDays(2),
            ],
            [
                'inspection_code' => 'INS-2026-00003',
                'booking' => $bookingsByCode['BKG-2026-00091'],
                'type' => 'post_rental',
                'overall_condition' => 'damaged',
                'status' => 'needs_action',
                'odometer_km' => 22780,
                'fuel_level' => '3/4 (75%)',
                'checklist' => array_merge($defaultChecklistGood, [
                    'exterior_body' => 'Rusak',
                    'tires_wheels' => 'Perlu Perhatian',
                ]),
                'estimated_damage_cost' => 450000,
                'notes' => 'Ditemukan baret cukup dalam pada bumper depan kiri + kekurangan BBM 1 bar.',
                'photo' => $inspDamageImg,
                'inspected_at' => now()->subDays(5),
            ],
            [
                'inspection_code' => 'INS-2026-00004',
                'booking' => $bookingsByCode['BKG-2026-00082'],
                'type' => 'post_rental',
                'overall_condition' => 'good',
                'status' => 'completed',
                'odometer_km' => 10340,
                'fuel_level' => 'Full (100%)',
                'checklist' => $defaultChecklistGood,
                'estimated_damage_cost' => 0,
                'notes' => 'Unit kembali bersih tanpa cacat, deposit siap direfund penuh.',
                'photo' => $inspGoodImg,
                'inspected_at' => now()->subDays(12),
            ],
            [
                'inspection_code' => 'INS-2026-00005',
                'booking' => $bookingsByCode['BKG-2026-00074'],
                'type' => 'post_rental',
                'overall_condition' => 'attention',
                'status' => 'pending',
                'odometer_km' => 41200,
                'fuel_level' => '1/2 (50%)',
                'checklist' => array_merge($defaultChecklistGood, [
                    'interior_cabin' => 'Perlu Perhatian',
                ]),
                'estimated_damage_cost' => 150000,
                'notes' => 'Kabin perlu deep cleaning tambahan karena noda minuman di jok baris ke-2.',
                'photo' => $inspDamageImg,
                'inspected_at' => now()->subDays(18),
            ],
        ];

        $inspectorId = $staffUsers[1]->id ?? $admin->id;
        foreach ($inspectionSpecs as $is) {
            $insp = VehicleInspection::updateOrCreate(
                ['inspection_code' => $is['inspection_code']],
                [
                    'booking_id' => $is['booking']->id,
                    'vehicle_id' => $is['booking']->vehicle_id,
                    'inspector_id' => $inspectorId,
                    'type' => $is['type'],
                    'inspected_at' => $is['inspected_at'],
                    'overall_condition' => $is['overall_condition'],
                    'status' => $is['status'],
                    'odometer_km' => $is['odometer_km'],
                    'fuel_level' => $is['fuel_level'],
                    'checklist' => $is['checklist'],
                    'estimated_damage_cost' => $is['estimated_damage_cost'],
                    'notes' => $is['notes'],
                ]
            );
            if ($insp->photos()->count() === 0) {
                $insp->photos()->create([
                    'photo_path' => $is['photo'],
                    'caption' => $insp->inspection_code . ' — Dokumentasi Lapangan',
                ]);
            }
        }

        // 9. Rental Settlements (Pending Refund, Approved Refund, Refunded, Pending Additional Charge)
        $settlementSpecs = [
            // Pending Refund -> test Approve Settlement & Process Refund!
            [
                'settlement_code' => 'STL-2026-00001',
                'booking' => $bookingsByCode['BKG-2026-00091'],
                'deposit_paid' => 1500000,
                'late_fee' => 100000,
                'damage_fee' => 450000,
                'other_fee' => 150000,
                'total_deduction' => 700000,
                'refund_amount' => 800000,
                'additional_charge' => 0,
                'type' => 'refund',
                'status' => 'pending',
                'notes' => 'Potongan baret bumper Rp 450rb, keterlambatan 1 jam Rp 100rb, selisih BBM Rp 150rb. Sisa refund Rp 800rb menunggu persetujuan.',
            ],
            // Approved Refund -> ready to click Process Refund!
            [
                'settlement_code' => 'STL-2026-00002',
                'booking' => $bookingsByCode['BKG-2026-00074'],
                'deposit_paid' => 1000000,
                'late_fee' => 0,
                'damage_fee' => 0,
                'other_fee' => 150000,
                'total_deduction' => 150000,
                'refund_amount' => 850000,
                'additional_charge' => 0,
                'type' => 'refund',
                'status' => 'approved',
                'processed_by' => $admin->id,
                'processed_at' => now()->subDays(1),
                'notes' => 'Telah disetujui Ops Manager, siap ditransfer ke rekening BCA pelanggan.',
            ],
            // Completed Refund
            [
                'settlement_code' => 'STL-2026-00003',
                'booking' => $bookingsByCode['BKG-2026-00082'],
                'deposit_paid' => 1000000,
                'late_fee' => 0,
                'damage_fee' => 0,
                'other_fee' => 0,
                'total_deduction' => 0,
                'refund_amount' => 1000000,
                'additional_charge' => 0,
                'type' => 'refund',
                'status' => 'refunded',
                'processed_by' => $admin->id,
                'processed_at' => now()->subDays(10),
                'notes' => 'Refund penuh 100% telah ditransfer ke rekening Siti Nurhaliza.',
            ],
            // Pending Additional Charge (Tagihan Tambahan tab!)
            [
                'settlement_code' => 'STL-2026-00004',
                'booking' => $bookingsByCode['BKG-2026-00107'],
                'deposit_paid' => 400000,
                'late_fee' => 300000,
                'damage_fee' => 350000,
                'other_fee' => 0,
                'total_deduction' => 650000,
                'refund_amount' => 0,
                'additional_charge' => 250000,
                'type' => 'additional_charge',
                'status' => 'pending',
                'notes' => 'Potongan melebihi nilai deposit Rp 400rb, terdapat kekurangan bayar Rp 250rb.',
            ],
        ];

        foreach ($settlementSpecs as $ss) {
            RentalSettlement::updateOrCreate(
                ['settlement_code' => $ss['settlement_code']],
                [
                    'booking_id' => $ss['booking']->id,
                    'deposit_paid' => $ss['deposit_paid'],
                    'late_fee' => $ss['late_fee'],
                    'damage_fee' => $ss['damage_fee'],
                    'other_fee' => $ss['other_fee'],
                    'total_deduction' => $ss['total_deduction'],
                    'refund_amount' => $ss['refund_amount'],
                    'additional_charge' => $ss['additional_charge'],
                    'type' => $ss['type'],
                    'status' => $ss['status'],
                    'processed_by' => $ss['processed_by'] ?? null,
                    'processed_at' => $ss['processed_at'] ?? null,
                    'notes' => $ss['notes'],
                ]
            );
        }

        // 10. Reviews on completed bookings
        foreach ([
            ['booking' => $bookingsByCode['BKG-2026-00082'], 'rating' => 5, 'comment' => 'Unit Innova Zenix Hybrid sangat bersih, irit BBM, dan proses serah terima cepat sekali!'],
            ['booking' => $bookingsByCode['BKG-2026-00074'], 'rating' => 4, 'comment' => 'HiAce sangat lega untuk rombongan kantor, AC dingin dan sopir ramah.'],
        ] as $rv) {
            Review::updateOrCreate(
                ['booking_id' => $rv['booking']->id],
                [
                    'user_id' => $rv['booking']->user_id,
                    'vehicle_id' => $rv['booking']->vehicle_id,
                    'rating' => $rv['rating'],
                    'comment' => $rv['comment'],
                ]
            );
        }

        // 11. Conversations & Messages (Unread for Admin, Unread for Customer, Resolved)
        if (Conversation::count() < 4) {
            // Thread 1: Unread for Admin (Dimas asking about pending booking & document verification)
            $c1 = Conversation::firstOrCreate(
                ['customer_id' => $custMap['dimas.pratama@gmail.com']->id, 'subject' => 'Konfirmasi Verifikasi KTP & Pembayaran BKG-2026-00101'],
                [
                    'booking_id' => $bookingsByCode['BKG-2026-00101']->id,
                    'category' => 'booking',
                    'status' => 'open',
                    'unread_admin_count' => 2,
                    'last_message_at' => now()->subMinutes(15),
                ]
            );
            if ($c1->messages()->count() === 0) {
                Message::create([
                    'conversation_id' => $c1->id,
                    'sender_id' => $custMap['dimas.pratama@gmail.com']->id,
                    'body' => 'Selamat siang Admin, saya sudah upload e-KTP, SIM A, serta bukti transfer rental & deposit untuk BKG-2026-00101.',
                    'is_read' => false,
                ]);
                Message::create([
                    'conversation_id' => $c1->id,
                    'sender_id' => $custMap['dimas.pratama@gmail.com']->id,
                    'body' => 'Mohon bantuannya untuk dicek ya Pak, karena lusa pagi unit akan dipakai ke bandara. Terima kasih!',
                    'is_read' => false,
                ]);
            }

            // Thread 2: Active rental extension inquiry (Aditya)
            $c2 = Conversation::firstOrCreate(
                ['customer_id' => $custMap['aditya.pratama@gmail.com']->id, 'subject' => 'Permintaan Perpanjangan Sewa 1 Hari di Bali'],
                [
                    'booking_id' => $bookingsByCode['BKG-2026-00106']->id,
                    'category' => 'rental',
                    'status' => 'open',
                    'unread_admin_count' => 1,
                    'last_message_at' => now()->subMinutes(40),
                ]
            );
            if ($c2->messages()->count() === 0) {
                Message::create([
                    'conversation_id' => $c2->id,
                    'sender_id' => $custMap['aditya.pratama@gmail.com']->id,
                    'body' => 'Halo tim operasional, apakah unit Xpander Cross bisa saya perpanjang 1 hari lagi sampai lusa sore?',
                    'is_read' => true,
                ]);
                Message::create([
                    'conversation_id' => $c2->id,
                    'sender_id' => $admin->id,
                    'body' => 'Halo Pak Aditya, jadwal unit masih tersedia untuk perpanjangan 1 hari. Silakan konfirmasi agar kami buatkan adendum biaya.',
                    'is_read' => false,
                ]);
                Message::create([
                    'conversation_id' => $c2->id,
                    'sender_id' => $custMap['aditya.pratama@gmail.com']->id,
                    'body' => 'Siap Pak, mohon diproses perpanjangannya ya.',
                    'is_read' => false,
                ]);
            }

            // Thread 3: Resolved refund confirmation (Siti)
            $c3 = Conversation::firstOrCreate(
                ['customer_id' => $custMap['siti.nurhaliza@gmail.com']->id, 'subject' => 'Konfirmasi Penerimaan Refund Deposit'],
                [
                    'booking_id' => $bookingsByCode['BKG-2026-00082']->id,
                    'category' => 'general',
                    'status' => 'resolved',
                    'unread_admin_count' => 0,
                    'last_message_at' => now()->subDays(2),
                ]
            );
            if ($c3->messages()->count() === 0) {
                Message::create([
                    'conversation_id' => $c3->id,
                    'sender_id' => $admin->id,
                    'body' => 'Halo Ibu Siti, refund deposit sebesar Rp 1.000.000 telah kami transfer kembali ke rekening Anda.',
                    'is_read' => true,
                ]);
                Message::create([
                    'conversation_id' => $c3->id,
                    'sender_id' => $custMap['siti.nurhaliza@gmail.com']->id,
                    'body' => 'Sudah masuk Pak, pelayanan TripMate mantap sekali. Terima kasih!',
                    'is_read' => true,
                ]);
            }
        }

        // 12. System Settings (seed defaults if empty)
        if (SystemSetting::count() === 0) {
            $groupMap = [
                'company_' => 'general',
                'operating_' => 'general',
                'min_rental' => 'booking',
                'max_rental' => 'booking',
                'booking_' => 'booking',
                'auto_approve' => 'booking',
                'require_ktp' => 'booking',
                'free_cancel' => 'cancellation',
                'late_cancel' => 'cancellation',
                'no_show' => 'cancellation',
                'default_deposit' => 'deposit',
                'min_deposit' => 'deposit',
                'deposit_refund' => 'deposit',
                'late_return' => 'penalty',
                'bank_' => 'payment',
                'ewallet_' => 'payment',
                'manual_transfer' => 'payment',
                'payment_verification' => 'payment',
            ];
            foreach (SystemSetting::DEFAULTS as $key => $val) {
                $grp = 'general';
                foreach ($groupMap as $prefix => $g) {
                    if (str_starts_with($key, $prefix)) {
                        $grp = $g;
                        break;
                    }
                }
                SystemSetting::create([
                    'group' => $grp,
                    'key' => $key,
                    'value' => $val,
                    'updated_by' => $admin->id,
                ]);
            }
        }

        // 13. Admin Activity Logs (if < 6)
        if (AdminActivityLog::count() < 6) {
            foreach ([
                ['action' => 'Verifikasi Pembayaran TRX-2026-00804', 'module' => 'Manajemen Pembayaran', 'desc' => 'Menyetujui transfer BCA Siti Nurhaliza untuk BKG-2026-00104.'],
                ['action' => 'Catat Inspeksi Pre-Rental INS-2026-00001', 'module' => 'Inspeksi & Kerusakan', 'desc' => 'Pemeriksaan 150 titik Pajero Sport Dakar lulus 100%.'],
                ['action' => 'Serah Terima Unit RNT-2026-00106', 'module' => 'Operasional Rental', 'desc' => 'Menyerahkan unit Xpander Cross di hub Badung Bali.'],
                ['action' => 'Proses Refund Deposit STL-2026-00003', 'module' => 'Settlement & Refund', 'desc' => 'Mengembalikan deposit Rp 1.000.000 tanpa potongan.'],
            ] as $lg) {
                AdminActivityLog::create([
                    'user_id' => $admin->id,
                    'action' => $lg['action'],
                    'module' => $lg['module'],
                    'description' => $lg['desc'],
                    'ip_address' => '127.0.0.1',
                ]);
            }
        }
    }

    /**
     * Generate a clean readable PNG card in storage/app/public so image previews & zoom modals work out-of-the-box.
     *
     * @param  array{0:int,1:int,2:int}  $rgb
     */
    private function ensureDummyImage(string $relativePath, string $headline, string $subline, array $rgb): string
    {
        if (Storage::disk('public')->exists($relativePath)) {
            return $relativePath;
        }

        if (function_exists('imagecreatetruecolor')) {
            $img = imagecreatetruecolor(720, 420);
            $bg = imagecolorallocate($img, $rgb[0], $rgb[1], $rgb[2]);
            $cardBg = imagecolorallocate($img, 255, 255, 255);
            $dark = imagecolorallocate($img, 23, 25, 28);
            $muted = imagecolorallocate($img, 95, 105, 115);
            $accent = imagecolorallocate($img, $rgb[0], $rgb[1], $rgb[2]);

            imagefilledrectangle($img, 0, 0, 720, 420, $bg);
            imagefilledrectangle($img, 28, 28, 692, 392, $cardBg);
            imagefilledrectangle($img, 28, 28, 692, 86, $accent);

            $white = imagecolorallocate($img, 255, 255, 255);
            imagestring($img, 5, 48, 48, 'TRIPMATE EXECUTIVE MOBILITY - DOKUMEN DUMMY', $white);
            imagestring($img, 5, 48, 130, $headline, $dark);
            imagestring($img, 4, 48, 175, $subline, $muted);
            imagestring($img, 3, 48, 235, 'Timestamp : ' . now()->format('Y-m-d H:i:s') . ' WIB', $muted);
            imagestring($img, 3, 48, 260, 'File      : ' . $relativePath, $muted);
            imagestring($img, 3, 48, 340, 'Sample preview generated automatically by OperationalDummySeeder', $accent);

            ob_start();
            imagepng($img);
            $pngData = (string) ob_get_clean();
            imagedestroy($img);
        } else {
            // Minimal valid 1x1 PNG fallback
            $pngData = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        }

        Storage::disk('public')->put($relativePath, $pngData);

        return $relativePath;
    }
}
