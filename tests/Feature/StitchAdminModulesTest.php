<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\Conversation;
use App\Models\RentalSettlement;
use App\Models\SystemSetting;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleInspection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StitchAdminModulesTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(UserRole $role, array $extra = []): User
    {
        return User::create(array_merge([
            'name' => ucfirst($role->value) . ' User',
            'email' => $role->value . uniqid() . '@tripmate.test',
            'password' => Hash::make('password123'),
            'role' => $role,
            'is_active' => true,
        ], $extra));
    }

    private function createVehicle(): Vehicle
    {
        return Vehicle::create([
            'vehicle_code' => 'TM-V-' . uniqid(),
            'license_plate' => 'B 1234 TM',
            'brand' => 'Toyota',
            'model' => 'Innova Zenix',
            'year' => 2025,
            'category' => 'mpv',
            'transmission' => 'automatic',
            'fuel_type' => 'hybrid',
            'seats' => 7,
            'suitable_terrain' => ['city', 'highway'],
            'suitable_road_conditions' => ['good', 'moderate'],
            'daily_rate' => 750000,
            'deposit_amount' => 1000000,
            'is_available' => true,
            'status' => 'active',
        ]);
    }

    private function createBooking(User $customer, Vehicle $vehicle, BookingStatus $status = BookingStatus::Confirmed): Booking
    {
        return Booking::create([
            'booking_code' => 'BKG-' . uniqid(),
            'user_id' => $customer->id,
            'vehicle_id' => $vehicle->id,
            'pickup_datetime' => now()->addDay(),
            'return_datetime' => now()->addDays(3),
            'pickup_address' => 'SCBD Jakarta',
            'return_address' => 'SCBD Jakarta',
            'rental_days' => 2,
            'daily_rate_snapshot' => 750000,
            'subtotal' => 1500000,
            'deposit_amount' => 1000000,
            'total_amount' => 2500000,
            'status' => $status,
        ]);
    }

    public function test_dedicated_admin_portal_auth_flow_and_customer_rejection(): void
    {
        $this->get(route('admin.portal'))->assertOk()->assertSee('Admin Portal');
        $this->get(route('admin.login'))->assertOk()->assertSee('Masuk ke Admin');
        $this->get(route('admin.password.request'))->assertOk()->assertSee('Lupa Password');
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));

        $customer = $this->createUser(UserRole::Customer);
        $this->post(route('admin.login.post'), [
            'email' => $customer->email,
            'password' => 'password123',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        $admin = $this->createUser(UserRole::Admin);
        $this->post(route('admin.login.post'), [
            'email' => $admin->email,
            'password' => 'password123',
        ])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_admin_and_staff_can_view_and_update_profile(): void
    {
        $staff = $this->createUser(UserRole::Staff);

        $this->actingAs($staff)->get(route('admin.profile.index'))
            ->assertOk()
            ->assertSee('Informasi Pribadi');

        $this->actingAs($staff)->put(route('admin.profile.update'), [
            'name' => 'Staff Updated Name',
            'email' => $staff->email,
            'phone' => '08123456789',
            'job_title' => 'Staff Inspeksi',
            'department' => 'Inspeksi Armada',
        ])->assertRedirect();

        $staff->refresh();
        $this->assertSame('Staff Updated Name', $staff->name);
        $this->assertSame('Staff Inspeksi', $staff->job_title);

        $this->actingAs($staff)->put(route('admin.profile.password'), [
            'current_password' => 'password123',
            'password' => 'newsecret123',
            'password_confirmation' => 'newsecret123',
        ])->assertRedirect();

        $this->assertTrue(Hash::check('newsecret123', $staff->fresh()->password));
    }

    public function test_document_verification_and_customer_management_workflows(): void
    {
        $admin = $this->createUser(UserRole::Admin);
        $customer = $this->createUser(UserRole::Customer, [
            'ktp_path' => 'documents/ktp-sample.jpg',
            'ktp_status' => 'pending',
            'sim_path' => 'documents/sim-sample.jpg',
            'sim_status' => 'pending',
        ]);

        $this->actingAs($admin)->get(route('admin.documents.index'))
            ->assertOk()
            ->assertSee($customer->name);

        $this->actingAs($admin)->patch(route('admin.documents.verify', [$customer, 'ktp']))
            ->assertRedirect();
        $this->assertSame('verified', $customer->fresh()->ktp_status);

        $this->actingAs($admin)->patch(route('admin.documents.reject', [$customer, 'sim']), [
            'reason' => 'Foto SIM buram',
        ])->assertRedirect();
        $this->assertSame('rejected', $customer->fresh()->sim_status);
        $this->assertSame('Foto SIM buram', $customer->fresh()->sim_rejection_reason);

        // Customer management
        $this->actingAs($admin)->get(route('admin.customers.index'))
            ->assertOk()
            ->assertSee($customer->email);

        $this->actingAs($admin)->patch(route('admin.customers.toggle-active', $customer))
            ->assertRedirect();
        $this->assertFalse($customer->fresh()->is_active);
    }

    public function test_rental_operations_inspections_settlements_messages_reports_and_settings(): void
    {
        $admin = $this->createUser(UserRole::Admin);
        $customer = $this->createUser(UserRole::Customer);
        $vehicle = $this->createVehicle();
        $booking = $this->createBooking($customer, $vehicle, BookingStatus::Confirmed);

        // 1. Operations: handover -> ongoing, return -> completed + auto settlement
        $this->actingAs($admin)->get(route('admin.operations.index'))->assertOk()->assertSee($booking->booking_code);
        $this->actingAs($admin)->patch(route('admin.operations.handover', $booking), [
            'odometer_start' => 12000,
            'fuel_level_start' => 'Full (100%)',
        ])->assertRedirect();
        $this->assertSame(BookingStatus::Ongoing, $booking->fresh()->status);

        // 2. Inspection
        $this->actingAs($admin)->post(route('admin.inspections.store'), [
            'booking_id' => $booking->id,
            'type' => 'post_rental',
            'overall_condition' => 'attention',
            'odometer_km' => 12400,
            'estimated_damage_cost' => 250000,
            'notes' => 'Baret tipis bumper kiri',
        ])->assertRedirect();
        $inspection = VehicleInspection::firstOrFail();
        $this->assertSame(250000.0, (float) $inspection->estimated_damage_cost);

        // Complete return -> auto-creates settlement taking 250k damage fee from 1M deposit
        $this->actingAs($admin)->patch(route('admin.operations.return', $booking), [
            'odometer_end' => 12400,
            'fuel_level_end' => 'Full (100%)',
        ])->assertRedirect();
        $this->assertSame(BookingStatus::Completed, $booking->fresh()->status);

        $settlement = RentalSettlement::where('booking_id', $booking->id)->firstOrFail();
        $this->assertSame(750000.0, (float) $settlement->refund_amount);

        // 3. Settlement approve + refund
        $this->actingAs($admin)->get(route('admin.settlements.index'))->assertOk()->assertSee($settlement->settlement_code);
        $this->actingAs($admin)->patch(route('admin.settlements.refund', $settlement))->assertRedirect();
        $this->assertSame('refunded', $settlement->fresh()->status);

        // 4. Messages
        $this->actingAs($admin)->post(route('admin.messages.store'), [
            'customer_id' => $customer->id,
            'booking_id' => $booking->id,
            'category' => 'rental',
            'subject' => 'Konfirmasi Pengembalian',
            'body' => 'Refund deposit Anda telah kami proses.',
        ])->assertRedirect();
        $conv = Conversation::firstOrFail();
        $this->actingAs($admin)->get(route('admin.messages.index', ['conversation' => $conv->id]))
            ->assertOk()
            ->assertSee('Refund deposit Anda telah kami proses.');

        // 5. Reports + CSV export
        $this->actingAs($admin)->get(route('admin.reports.index'))->assertOk()->assertSee('Laporan &amp; Analitik', false);
        $this->actingAs($admin)->get(route('admin.reports.export'))->assertOk();

        // 6. System Settings (Admin-only)
        $this->actingAs($admin)->get(route('admin.settings.index'))->assertOk()->assertSee('Pengaturan Sistem');
        $this->actingAs($admin)->put(route('admin.settings.update'), [
            'company_name' => 'TripMate Executive Pro',
            'company_email' => 'ops@tripmate.id',
            'min_rental_days' => 1,
            'max_rental_days' => 30,
            'booking_hold_hours' => 12,
            'free_cancel_hours_before_pickup' => 24,
            'late_cancel_fee_percent' => 20,
            'no_show_fee_percent' => 50,
            'default_deposit_percent' => 25,
            'min_deposit_amount' => 500000,
            'deposit_refund_sla_days' => 2,
            'late_return_grace_minutes' => 60,
            'late_return_hourly_fee' => 120000,
            'late_return_full_day_threshold_hours' => 6,
            'bank_name' => 'BCA',
            'bank_account_number' => '1234567890',
            'bank_account_holder' => 'PT TripMate',
            'payment_verification_sla_hours' => 2,
        ])->assertRedirect();
        $this->assertSame('TripMate Executive Pro', SystemSetting::getValue('company_name'));
    }

    public function test_staff_permissions_strictly_gate_new_stitch_modules(): void
    {
        $staff = $this->createUser(UserRole::Staff, [
            'staff_permissions' => ['verify_documents', 'manage_inspections'],
        ]);

        // Allowed
        $this->actingAs($staff)->get(route('admin.documents.index'))->assertOk();
        $this->actingAs($staff)->get(route('admin.inspections.index'))->assertOk();

        // Denied
        $this->actingAs($staff)->get(route('admin.customers.index'))->assertForbidden();
        $this->actingAs($staff)->get(route('admin.operations.index'))->assertForbidden();
        $this->actingAs($staff)->get(route('admin.settlements.index'))->assertForbidden();
        $this->actingAs($staff)->get(route('admin.reports.index'))->assertForbidden();
        $this->actingAs($staff)->get(route('admin.messages.index'))->assertForbidden();
        $this->actingAs($staff)->get(route('admin.settings.index'))->assertForbidden();
    }

    public function test_customer_and_admin_two_way_messaging_with_ownership_isolation(): void
    {
        $admin = $this->createUser(UserRole::Admin);
        $customer1 = $this->createUser(UserRole::Customer);
        $customer2 = $this->createUser(UserRole::Customer);

        // Customer 1 sees message icon link on dashboard
        $this->actingAs($customer1)->get(route('customer.dashboard'))
            ->assertOk()
            ->assertSee(route('customer.messages.index'));

        // Customer 1 starts conversation -> unread_admin_count = 1
        $this->actingAs($customer1)->post(route('customer.messages.store'), [
            'category' => 'booking',
            'subject' => 'Tanya Unit Zenix',
            'body' => 'Halo admin, apakah unit tersedia besok?',
        ])->assertRedirect();

        $conv = Conversation::firstOrFail();
        $this->assertSame(1, $conv->unread_admin_count);

        // Admin replies
        $this->actingAs($admin)->post(route('admin.messages.reply', $conv), [
            'body' => 'Halo! Unit tersedia dan siap jalan.',
        ])->assertRedirect();

        // Customer 1 reads reply and replies back -> unread_admin_count increments
        $this->actingAs($customer1)->get(route('customer.messages.index', ['conversation' => $conv->id]))
            ->assertOk()
            ->assertSee('Halo! Unit tersedia dan siap jalan.');

        $this->actingAs($customer1)->post(route('customer.messages.reply', $conv), [
            'body' => 'Siap, terima kasih admin!',
        ])->assertRedirect();
        $this->assertSame(1, $conv->fresh()->unread_admin_count);

        // Customer 2 cannot read or reply to Customer 1's conversation
        $this->actingAs($customer2)->get(route('customer.messages.index', ['conversation' => $conv->id]))
            ->assertForbidden();
        $this->actingAs($customer2)->post(route('customer.messages.reply', $conv), [
            'body' => 'Coba menyusup',
        ])->assertForbidden();
    }

    public function test_per_page_dropdown_works_across_tables(): void
    {
        $admin = $this->createUser(UserRole::Admin);
        for ($i = 0; $i < 7; $i++) {
            $this->createVehicle();
        }

        $this->actingAs($admin)->get(route('admin.vehicles.index', ['per_page' => 5]))
            ->assertOk()
            ->assertSee('tmChangePerPage')
            ->assertSee('<option value="5" selected>', false)
            ->assertSee('<option value="100"', false)
            ->assertSee('Menampilkan 1–5 dari 7 kendaraan');

        $this->actingAs($admin)->get(route('admin.vehicles.index', ['per_page' => 25]))
            ->assertOk()
            ->assertSee('<option value="25" selected>', false)
            ->assertSee('Menampilkan 1–7 dari 7 kendaraan');
    }
}
