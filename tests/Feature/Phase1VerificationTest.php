<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\TourismPackage;
use App\Models\Homestay;
use App\Models\Booking;
use App\Models\Transaction;
use App\Models\QrTicket;

class Phase1VerificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('db:seed');
    }

    public function test_seeders_count()
    {
        $this->assertEquals(5, User::count());
        $this->assertEquals(10, TourismPackage::count());
        $this->assertEquals(5, Homestay::count());
        $this->assertEquals(20, Booking::count());
        $this->assertEquals(20, Transaction::count());
        $this->assertTrue(QrTicket::count() > 0);
    }

    public function test_super_admin_redirect()
    {
        $admin = User::where('role', User::ROLE_SUPER_ADMIN)->first();
        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_customer_redirect()
    {
        $customer = User::where('role', User::ROLE_CUSTOMER)->first();
        $response = $this->post('/login', [
            'email' => $customer->email,
            'password' => 'password',
        ]);
        $response->assertRedirect('/');
    }

    public function test_middleware_role()
    {
        \Illuminate\Support\Facades\Route::get('/admin-only', function () {
            return 'secret';
        })->middleware(['auth', 'role:super_admin']);

        $customer = User::where('role', User::ROLE_CUSTOMER)->first();
        $response = $this->actingAs($customer)->get('/admin-only');
        $response->assertStatus(403);

        $admin = User::where('role', User::ROLE_SUPER_ADMIN)->first();
        $response = $this->actingAs($admin)->get('/admin-only');
        $response->assertStatus(200);
    }

    public function test_relationships()
    {
        $booking = Booking::with(['customer', 'tourismPackage', 'transaction'])->first();
        $this->assertNotNull($booking->customer);
        $this->assertNotNull($booking->tourismPackage);
        $this->assertNotNull($booking->transaction);
        
        $homestay = Homestay::with('images')->first();
        $this->assertTrue($homestay->images->count() > 0);
    }

    public function test_registration_redirect()
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'testuser@desaos.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);
        $response->assertRedirect('/');
        $user = User::where('email', 'testuser@desaos.com')->first();
        $this->assertNotNull($user);
        $this->assertEquals(User::ROLE_CUSTOMER, $user->role);
    }
}
