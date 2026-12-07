<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminVehicleCreateWithImagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_vehicle_with_primary_and_gallery_images(): void
    {
        Storage::fake('public');

        $admin = User::create([
            'name' => 'Admin Armada',
            'email' => 'admin.armada@tripmate.com',
            'password' => 'secret123',
            'role' => UserRole::Admin,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.vehicles.create'))
            ->assertOk()
            ->assertSee('Foto Armada Mobil')
            ->assertSee('primary_image');

        $primary = UploadedFile::fake()->image('zenix-main.jpg');
        $gallery1 = UploadedFile::fake()->image('zenix-interior.png');
        $gallery2 = UploadedFile::fake()->image('zenix-side.jpg');

        $response = $this->actingAs($admin)->post(route('admin.vehicles.store'), [
            'vehicle_code' => 'TM-888',
            'brand' => 'Toyota',
            'model' => 'Innova Zenix',
            'year' => 2025,
            'category' => 'mpv',
            'transmission' => 'automatic',
            'fuel_type' => 'hybrid',
            'seats' => 7,
            'luggage_capacity_l' => 450,
            'ground_clearance_mm' => 185,
            'suitable_terrain' => ['city', 'highway'],
            'suitable_road_conditions' => ['good', 'moderate'],
            'daily_rate' => 750000,
            'deposit_amount' => 1000000,
            'status' => 'active',
            'is_available' => '1',
            'has_ac' => '1',
            'alt_text' => 'Toyota Innova Zenix Silver',
            'primary_image' => $primary,
            'images' => [$gallery1, $gallery2],
        ]);

        $vehicle = Vehicle::where('vehicle_code', 'TM-888')->firstOrFail();
        $response->assertRedirect(route('admin.vehicles.edit', $vehicle));

        $this->assertCount(3, $vehicle->images);
        $this->assertNotNull($vehicle->primaryImage);
        $this->assertTrue($vehicle->primaryImage->is_primary);
        $this->assertSame('Toyota Innova Zenix Silver', $vehicle->primaryImage->alt_text);

        foreach ($vehicle->images as $img) {
            Storage::disk('public')->assertExists($img->image_path);
        }
    }
}
