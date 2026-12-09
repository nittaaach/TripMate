<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminStaffManagementTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
            'role' => UserRole::Admin,
            'is_active' => true,
        ]);
    }

    public function test_only_admin_can_access_staff_management(): void
    {
        $admin = $this->createAdmin();
        $staff = User::create([
            'name' => 'Staff A',
            'email' => 'staff-a@test.com',
            'password' => Hash::make('password'),
            'role' => UserRole::Staff,
            'is_active' => true,
        ]);
        $customer = User::create([
            'name' => 'Customer A',
            'email' => 'cust-a@test.com',
            'password' => Hash::make('password'),
            'role' => UserRole::Customer,
            'is_active' => true,
        ]);

        $this->actingAs($admin)->get(route('admin.staff.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.staff.create'))
            ->assertOk()
            ->assertSee('value="manage_bookings"', false)
            ->assertSee('value="verify_documents"', false);
        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('dashboardPrimaryChart')
            ->assertSee('dashboardDistributionChart')
            ->assertSee('Status Booking');

        $this->actingAs($staff)->get(route('admin.staff.index'))->assertForbidden();
        $this->actingAs($staff)->get(route('admin.staff.create'))->assertForbidden();

        $this->actingAs($customer)->get(route('admin.staff.index'))->assertForbidden();
    }

    public function test_admin_can_create_staff_with_specific_permissions_and_they_are_enforced(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->post(route('admin.staff.store'), [
            'name' => 'Staff Armada',
            'email' => 'armada@tripmate.test',
            'phone' => '081234567890',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'is_active' => '1',
            'permissions' => ['manage_vehicles', 'manage_destinations'],
        ]);

        $response->assertRedirect(route('admin.staff.index'));

        $staff = User::where('email', 'armada@tripmate.test')->firstOrFail();
        $this->assertSame(UserRole::Staff, $staff->role);
        $this->assertTrue($staff->is_active);
        $this->assertSame(['manage_vehicles', 'manage_destinations'], $staff->resolvedPermissions());

        // Allowed modules
        $this->actingAs($staff)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee('Pendapatan Terverifikasi')
            ->assertSee('Distribusi Kategori Armada Kendaraan')
            ->assertSee('Status Armada')
            ->assertSee('dashboardPrimaryChart')
            ->assertSee('dashboardDistributionChart')
            ->assertSee('Manajemen Armada')
            ->assertSee('Destinasi Wisata')
            ->assertDontSee('Manajemen Staff');

        $this->actingAs($staff)->get(route('admin.vehicles.index'))->assertOk();
        $this->actingAs($staff)->get(route('admin.vehicles.create'))->assertOk();
        $this->actingAs($staff)->get(route('admin.destinations.index'))->assertOk();

        // Denied modules
        $this->actingAs($staff)->get(route('admin.payments.index'))->assertForbidden();
        $this->actingAs($staff)->get(route('admin.bookings.index'))->assertForbidden();
        $this->actingAs($staff)->get(route('admin.maintenance.index'))->assertForbidden();
    }

    public function test_admin_can_update_staff_permissions_toggle_status_and_delete(): void
    {
        $admin = $this->createAdmin();
        $staff = User::create([
            'name' => 'Staff Keuangan',
            'email' => 'finance@tripmate.test',
            'password' => Hash::make('password123'),
            'role' => UserRole::Staff,
            'is_active' => true,
            'staff_permissions' => ['manage_vehicles'],
        ]);

        // Update permissions from manage_vehicles -> manage_payments + manage_bookings
        $this->actingAs($admin)->put(route('admin.staff.update', $staff), [
            'name' => 'Staff Keuangan Updated',
            'email' => 'finance@tripmate.test',
            'phone' => '081299998888',
            'is_active' => '1',
            'permissions' => ['manage_payments', 'manage_bookings'],
        ])->assertRedirect(route('admin.staff.index'));

        $staff->refresh();
        $this->assertSame('Staff Keuangan Updated', $staff->name);
        $this->assertTrue($staff->hasPermission('manage_payments'));
        $this->assertTrue($staff->hasPermission('manage_bookings'));
        $this->assertFalse($staff->hasPermission('manage_vehicles'));

        $this->actingAs($staff)->get(route('admin.payments.index'))->assertOk();
        $this->actingAs($staff)->get(route('admin.dashboard'))->assertOk()->assertSee('Pendapatan Terverifikasi');
        $this->actingAs($staff)->get(route('admin.vehicles.index'))->assertForbidden();

        // Deactivate staff -> blocked from admin area
        $this->actingAs($admin)->patch(route('admin.staff.toggle-active', $staff))
            ->assertRedirect(route('admin.staff.index'));
        $staff->refresh();
        $this->assertFalse($staff->is_active);
        $this->actingAs($staff)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($staff)->get(route('admin.payments.index'))->assertForbidden();

        // Reactivate then delete
        $this->actingAs($admin)->patch(route('admin.staff.toggle-active', $staff))
            ->assertRedirect(route('admin.staff.index'));
        $this->actingAs($admin)->delete(route('admin.staff.destroy', $staff))
            ->assertRedirect(route('admin.staff.index'));
        $this->assertDatabaseMissing('users', ['id' => $staff->id]);
    }

    public function test_staff_management_rejects_non_staff_users(): void
    {
        $admin = $this->createAdmin();
        $customer = User::create([
            'name' => 'Customer Biasa',
            'email' => 'customer@tripmate.test',
            'password' => Hash::make('password123'),
            'role' => UserRole::Customer,
            'is_active' => true,
        ]);

        $this->actingAs($admin)->get(route('admin.staff.edit', $customer))->assertNotFound();
        $this->actingAs($admin)->delete(route('admin.staff.destroy', $customer))->assertNotFound();
    }
}
