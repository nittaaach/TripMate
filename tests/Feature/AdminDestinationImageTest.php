<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Destination;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminDestinationImageTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::create([
            'name' => 'Admin Destinasi',
            'email' => 'admin.dest@tripmate.com',
            'password' => 'secret123',
            'role' => UserRole::Admin,
        ]);
    }

    public function test_admin_can_create_destination_with_more_than_five_images_and_see_carousel_in_index(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();

        $files = [];
        for ($i = 1; $i <= 6; $i++) {
            $files[] = UploadedFile::fake()->image("bromo-{$i}.jpg");
        }

        $response = $this->actingAs($admin)->post(route('admin.destinations.store'), [
            'name' => 'Gunung Bromo',
            'city' => 'Probolinggo',
            'province' => 'Jawa Timur',
            'latitude' => -7.9425,
            'longitude' => 112.9530,
            'terrain_type' => 'offroad',
            'road_condition' => 'offroad',
            'is_active' => '1',
            'images' => $files,
        ]);

        $response->assertRedirect(route('admin.destinations.index'));

        $destination = Destination::where('name', 'Gunung Bromo')->with('images')->firstOrFail();
        $this->assertCount(6, $destination->images);
        $this->assertNotNull($destination->image_path);
        $this->assertTrue($destination->images->first()->is_primary);

        foreach ($destination->images as $img) {
            Storage::disk('public')->assertExists($img->image_path);
        }

        $this->actingAs($admin)
            ->get(route('admin.destinations.index'))
            ->assertOk()
            ->assertSee('destPreviewCarousel')
            ->assertSee('6 foto')
            ->assertSee($destination->image_path);

        // Customer destination catalog & detail pages also render carousel images
        $this->get(route('customer.destinations.index'))
            ->assertOk()
            ->assertSee('destCardCarousel-' . $destination->id)
            ->assertSee('6 Foto')
            ->assertSee($destination->image_path);

        $this->get(route('customer.destinations.show', $destination->slug))
            ->assertOk()
            ->assertSee('destShowCarousel')
            ->assertSee($destination->image_path);
    }

    public function test_admin_can_add_and_delete_individual_images_on_destination_update(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();

        $destination = Destination::create([
            'name' => 'Kawah Putih',
            'slug' => 'kawah-putih',
            'city' => 'Bandung',
            'province' => 'Jawa Barat',
            'terrain_type' => 'mountain',
            'road_condition' => 'moderate',
            'is_active' => true,
        ]);

        $img1Path = UploadedFile::fake()->image('kp1.jpg')->store('destinations', 'public');
        $img2Path = UploadedFile::fake()->image('kp2.jpg')->store('destinations', 'public');

        $img1 = $destination->images()->create(['image_path' => $img1Path, 'is_primary' => true, 'sort_order' => 1]);
        $img2 = $destination->images()->create(['image_path' => $img2Path, 'is_primary' => false, 'sort_order' => 2]);
        $destination->update(['image_path' => $img1Path]);

        $newUploads = [
            UploadedFile::fake()->image('kp3.png'),
            UploadedFile::fake()->image('kp4.png'),
        ];

        $this->actingAs($admin)->put(route('admin.destinations.update', $destination), [
            'name' => 'Kawah Putih Ciwidey',
            'slug' => 'kawah-putih',
            'city' => 'Bandung',
            'province' => 'Jawa Barat',
            'terrain_type' => 'mountain',
            'road_condition' => 'moderate',
            'is_active' => '1',
            'remove_image_ids' => [$img1->id],
            'images' => $newUploads,
        ])->assertRedirect(route('admin.destinations.index'));

        $destination->refresh();
        $destination->load('images');

        $this->assertCount(3, $destination->images);
        Storage::disk('public')->assertMissing($img1Path);
        Storage::disk('public')->assertExists($img2Path);
        $this->assertSame($img2Path, $destination->image_path);
    }
}
