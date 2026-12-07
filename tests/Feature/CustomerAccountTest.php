<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CustomerAccountTest extends TestCase
{
    use RefreshDatabase;

    private function createCustomer(array $overrides = []): User
    {
        return User::create(array_merge([
            'name' => 'Dimas Pratama',
            'email' => 'dimas@example.com',
            'password' => 'password123',
            'phone' => '081234567890',
            'role' => UserRole::Customer,
            'is_active' => true,
        ], $overrides));
    }

    public function test_guests_are_redirected_from_account_page(): void
    {
        $this->get(route('customer.profile'))->assertRedirect(route('login'));
        $this->put(route('customer.profile.update'))->assertRedirect(route('login'));
    }

    public function test_authenticated_customer_can_view_account_page(): void
    {
        $user = $this->createCustomer();

        $this->actingAs($user)
            ->get(route('customer.profile'))
            ->assertOk()
            ->assertSee('Akun Saya')
            ->assertSee('Dokumen Identitas (KTP & SIM)')
            ->assertSee('Informasi Pribadi')
            ->assertSee('Keamanan Akun')
            ->assertSee('Preferensi Akun')
            ->assertSee($user->customer_code)
            ->assertSee($user->name);
    }

    public function test_customer_can_update_personal_information(): void
    {
        $user = $this->createCustomer();

        $response = $this->actingAs($user)
            ->put(route('customer.profile.update'), [
                'name' => 'Dimas Pratama Putra',
                'phone' => '081299998888',
                'nik' => '3273041708940002',
                'birth_date' => '1994-08-17',
                'gender' => 'laki-laki',
                'address' => 'Jl. Margonda Raya No. 128',
                'city' => 'Kota Depok',
                'province' => 'Jawa Barat',
                'postal_code' => '16423',
            ]);

        $response->assertRedirect(route('customer.profile'));

        $user->refresh();
        $this->assertSame('Dimas Pratama Putra', $user->name);
        $this->assertSame('081299998888', $user->phone);
        $this->assertSame('3273041708940002', $user->nik);
        $this->assertSame('1994-08-17', $user->birth_date->format('Y-m-d'));
        $this->assertSame('laki-laki', $user->gender);
        $this->assertSame('Kota Depok', $user->city);
        $this->assertSame('16423', $user->postal_code);
    }

    public function test_verified_nik_cannot_be_overwritten_via_profile_update(): void
    {
        $user = $this->createCustomer([
            'nik' => '3273041708940002',
            'ktp_status' => 'verified',
        ]);

        $this->actingAs($user)
            ->put(route('customer.profile.update'), [
                'name' => 'Dimas Pratama',
                'phone' => '081234567890',
                'nik' => '9999999999999999',
            ])
            ->assertRedirect(route('customer.profile'));

        $this->assertSame('3273041708940002', $user->fresh()->nik);
    }

    public function test_customer_can_update_password_with_valid_current_password(): void
    {
        $user = $this->createCustomer();

        $this->actingAs($user)
            ->put(route('customer.profile.password'), [
                'current_password' => 'wrong-password',
                'password' => 'newsecret123',
                'password_confirmation' => 'newsecret123',
            ])
            ->assertSessionHasErrors('current_password');

        $this->actingAs($user)
            ->put(route('customer.profile.password'), [
                'current_password' => 'password123',
                'password' => 'newsecret123',
                'password_confirmation' => 'newsecret123',
            ])
            ->assertRedirect(route('customer.profile'))
            ->assertSessionHas('success');

        $this->assertTrue(Hash::check('newsecret123', $user->fresh()->password));
    }

    public function test_customer_can_upload_and_preview_identity_documents(): void
    {
        Storage::fake('local');
        $user = $this->createCustomer();

        $ktpFile = UploadedFile::fake()->image('ktp.jpg');
        $this->actingAs($user)
            ->post(route('customer.profile.documents'), [
                'type' => 'ktp',
                'nik' => '3273041708940002',
                'document_file' => $ktpFile,
            ])
            ->assertRedirect(route('customer.profile') . '#dokumen-identitas');

        $user->refresh();
        $this->assertSame('pending', $user->ktp_status);
        $this->assertNotNull($user->ktp_path);
        Storage::disk('local')->assertExists($user->ktp_path);

        $this->actingAs($user)
            ->get(route('customer.profile.documents.preview', 'ktp'))
            ->assertOk();

        $simFile = UploadedFile::fake()->image('sim.png');
        $this->actingAs($user)
            ->post(route('customer.profile.documents'), [
                'type' => 'sim',
                'sim_number' => '940218040001',
                'sim_expiry' => now()->addYears(2)->format('Y-m-d'),
                'document_file' => $simFile,
            ])
            ->assertRedirect(route('customer.profile') . '#dokumen-identitas');

        $user->refresh();
        $this->assertSame('pending', $user->sim_status);
        $this->assertSame('940218040001', $user->sim_number);
        Storage::disk('local')->assertExists($user->sim_path);
    }

    public function test_customer_can_upload_avatar_and_update_preferences(): void
    {
        Storage::fake('public');
        $user = $this->createCustomer();

        $avatar = UploadedFile::fake()->image('avatar.jpg');
        $this->actingAs($user)
            ->post(route('customer.profile.avatar'), [
                'avatar' => $avatar,
            ])
            ->assertRedirect(route('customer.profile'));

        $user->refresh();
        $this->assertNotNull($user->avatar_path);
        Storage::disk('public')->assertExists($user->avatar_path);

        $this->actingAs($user)
            ->put(route('customer.profile.preferences'), [
                'preferred_language' => 'en',
                'preferred_timezone' => 'WITA',
            ])
            ->assertRedirect(route('customer.profile'));

        $user->refresh();
        $this->assertSame('en', $user->preferred_language);
        $this->assertSame('WITA', $user->preferred_timezone);
    }
}
