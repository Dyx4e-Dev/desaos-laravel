<?php

namespace Tests\Feature;

use App\Models\TourismPackage;
use App\Models\User;
use App\Models\Booking;
use App\Models\Transaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('db:seed');
    }

    public function test_customer_can_create_booking()
    {
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $package = TourismPackage::factory()->create(['status' => 'published', 'price' => 100000, 'capacity' => 10]);

        $response = $this->actingAs($customer)->post(route('bookings.store', $package->id), [
            'booking_date' => now()->addDays(2)->format('Y-m-d'),
            'participants' => 2,
        ]);

        $booking = Booking::where('customer_id', $customer->id)->first();
        $response->assertRedirect(route('bookings.show', $booking->booking_code));

        $this->assertDatabaseHas('bookings', [
            'customer_id' => $customer->id,
            'tourism_package_id' => $package->id,
            'participants' => 2,
            'total_price' => (100000 * 2) + ((100000 * 2) * 0.11), // subtotal + tax
        ]);

        $this->assertDatabaseHas('transactions', [
            'booking_id' => $booking->id,
            'subtotal' => 200000,
            'tax' => 22000,
            'final_amount' => 222000,
        ]);
    }

    public function test_cannot_book_past_date()
    {
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $package = TourismPackage::factory()->create(['status' => 'published']);

        $response = $this->actingAs($customer)->post(route('bookings.store', $package->id), [
            'booking_date' => now()->subDay()->format('Y-m-d'),
            'participants' => 1,
        ]);

        $response->assertSessionHasErrors('booking_date');
        $this->assertEquals(0, Booking::where('customer_id', $customer->id)->count());
    }

    public function test_prevents_overbooking()
    {
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $package = TourismPackage::factory()->create(['status' => 'published', 'capacity' => 5]);

        // First booking takes 4 slots
        $this->actingAs($customer)->post(route('bookings.store', $package->id), [
            'booking_date' => now()->addDays(2)->format('Y-m-d'),
            'participants' => 4,
        ]);

        // Second booking attempts to take 2 slots (total 6 > 5)
        $response = $this->actingAs($customer)->post(route('bookings.store', $package->id), [
            'booking_date' => now()->addDays(2)->format('Y-m-d'),
            'participants' => 2,
        ]);

        $response->assertSessionHasErrors('participants');
        $this->assertEquals(1, Booking::where('customer_id', $customer->id)->count());
    }

    public function test_village_admin_can_only_manage_own_bookings()
    {
        $villageAdmin = User::factory()->create(['role' => User::ROLE_VILLAGE_ADMIN]);
        $ownPackage = TourismPackage::factory()->create(['created_by' => $villageAdmin->id]);
        $otherPackage = TourismPackage::factory()->create();

        $ownBooking = Booking::factory()->create(['tourism_package_id' => $ownPackage->id, 'status' => 'pending']);
        $otherBooking = Booking::factory()->create(['tourism_package_id' => $otherPackage->id, 'status' => 'pending']);

        $response = $this->actingAs($villageAdmin)->get(route('admin.bookings.index'));
        $response->assertSee($ownBooking->booking_code);
        $response->assertDontSee($otherBooking->booking_code);

        // Try to update other booking
        $response = $this->actingAs($villageAdmin)->put(route('admin.bookings.update', $otherBooking->id), [
            'status' => 'confirmed'
        ]);
        $response->assertForbidden();

        // Try to update own booking
        $response = $this->actingAs($villageAdmin)->put(route('admin.bookings.update', $ownBooking->id), [
            'status' => 'confirmed'
        ]);
        $response->assertRedirect();
        $this->assertEquals('confirmed', $ownBooking->fresh()->status);
    }
}
