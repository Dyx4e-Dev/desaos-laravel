<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use App\Models\User;
use App\Models\TourismPackage;

class TourismPackageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('db:seed');
    }

    public function test_super_admin_can_view_any_package()
    {
        $admin = User::where('role', User::ROLE_SUPER_ADMIN)->first();
        $response = $this->actingAs($admin)->get(route('admin.packages.index'));
        $response->assertStatus(200);
    }

    public function test_village_admin_can_only_view_own_packages()
    {
        $villageAdmin = User::factory()->create(['role' => User::ROLE_VILLAGE_ADMIN]);
        $ownPackage = TourismPackage::factory()->create(['created_by' => $villageAdmin->id]);
        $otherPackage = TourismPackage::factory()->create();

        $response = $this->actingAs($villageAdmin)->get(route('admin.packages.index'));
        $response->assertStatus(200);
        $response->assertSee($ownPackage->name);
        $response->assertDontSee($otherPackage->name);
    }

    public function test_can_create_package_with_image()
    {
        Storage::fake('public');
        $admin = User::where('role', User::ROLE_SUPER_ADMIN)->first();

        $file = UploadedFile::fake()->image('cover.jpg');

        $response = $this->actingAs($admin)->post(route('admin.packages.store'), [
            'name' => 'New Package Test',
            'category' => 'Nature',
            'location' => 'Bali',
            'price' => 100000,
            'duration' => '1 Day',
            'capacity' => 10,
            'description' => 'Test Desc',
            'status' => 'published',
            'cover_image' => $file,
        ]);

        $response->assertRedirect(route('admin.packages.index'));
        $this->assertDatabaseHas('tourism_packages', ['name' => 'New Package Test']);
        
        $package = TourismPackage::where('name', 'New Package Test')->first();
        Storage::disk('public')->assertExists($package->cover_image);
    }

    public function test_can_soft_delete_and_restore_package()
    {
        $admin = User::where('role', User::ROLE_SUPER_ADMIN)->first();
        $package = TourismPackage::factory()->create(['created_by' => $admin->id]);

        $response = $this->actingAs($admin)->delete(route('admin.packages.destroy', $package));
        $response->assertRedirect(route('admin.packages.index'));
        $this->assertSoftDeleted($package);

        $response = $this->actingAs($admin)->post(route('admin.packages.restore', $package->id));
        $response->assertRedirect(route('admin.packages.index'));
        $this->assertNotSoftDeleted($package);
    }

    public function test_public_can_view_published_packages()
    {
        $publishedPackage = TourismPackage::factory()->create(['status' => 'published']);
        $draftPackage = TourismPackage::factory()->create(['status' => 'draft']);

        $response = $this->get(route('packages.index'));
        $response->assertStatus(200);
        $response->assertSee($publishedPackage->name);
        $response->assertDontSee($draftPackage->name);

        $response = $this->get(route('packages.show', $publishedPackage->slug));
        $response->assertStatus(200);
        $response->assertSee($publishedPackage->name);

        $response = $this->get(route('packages.show', $draftPackage->slug));
        $response->assertStatus(404);
    }
}
