<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\QrTicket;
use App\Models\TourismPackage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TicketTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function test_ticket_is_generated_when_booking_confirmed()
    {
        $admin = User::factory()->create(['role' => User::ROLE_SUPER_ADMIN]);
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $package = TourismPackage::factory()->create();
        
        $booking = Booking::factory()->create([
            'customer_id' => $customer->id,
            'tourism_package_id' => $package->id,
            'status' => 'pending'
        ]);

        $response = $this->actingAs($admin)
            ->put(route('admin.bookings.update', $booking), [
                'status' => 'confirmed'
            ]);
            
        $this->assertDatabaseHas('qr_tickets', [
            'booking_id' => $booking->id,
            'status' => 'active',
        ]);

        $ticket = QrTicket::where('booking_id', $booking->id)->first();
        Storage::disk('public')->assertExists($ticket->qr_image_path);
    }

    public function test_ticket_validation_rejects_used_ticket()
    {
        $admin = User::factory()->create(['role' => User::ROLE_SUPER_ADMIN]);
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $package = TourismPackage::factory()->create();

        $booking = Booking::factory()->create([
            'customer_id' => $customer->id,
            'tourism_package_id' => $package->id,
        ]);
        
        $ticket = QrTicket::factory()->create([
            'booking_id' => $booking->id,
            'status' => 'used',
            'checked_in_at' => now()->subDay(),
        ]);

        $response = $this->actingAs($admin)
            ->postJson(route('admin.tickets.validate'), [
                'ticket_code' => $ticket->ticket_code
            ]);

        $response->assertStatus(422);
        $response->assertJson(['valid' => false]);
        $this->assertStringContainsString('already been used', $response->json('message'));
    }

    public function test_ticket_validation_rejects_expired_ticket()
    {
        $admin = User::factory()->create(['role' => User::ROLE_SUPER_ADMIN]);
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $package = TourismPackage::factory()->create();

        $booking = Booking::factory()->create([
            'customer_id' => $customer->id,
            'tourism_package_id' => $package->id,
        ]);
        
        $ticket = QrTicket::factory()->create([
            'booking_id' => $booking->id,
            'status' => 'active',
            'expired_at' => now()->subDay(),
        ]);

        $response = $this->actingAs($admin)
            ->postJson(route('admin.tickets.validate'), [
                'ticket_code' => $ticket->ticket_code
            ]);

        $response->assertStatus(422);
        $response->assertJson(['valid' => false]);
        $this->assertStringContainsString('expired', $response->json('message'));
    }

    public function test_check_in_marks_ticket_as_used()
    {
        $admin = User::factory()->create(['role' => User::ROLE_SUPER_ADMIN]);
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $package = TourismPackage::factory()->create();

        $booking = Booking::factory()->create([
            'customer_id' => $customer->id,
            'tourism_package_id' => $package->id,
            'status' => 'confirmed'
        ]);
        
        $ticket = QrTicket::factory()->create([
            'booking_id' => $booking->id,
            'status' => 'active',
            'expired_at' => now()->addDay(),
        ]);

        $response = $this->actingAs($admin)
            ->post(route('admin.tickets.check-in', $ticket->ticket_code));

        $response->assertSessionHas('success');
        
        $this->assertDatabaseHas('qr_tickets', [
            'id' => $ticket->id,
            'status' => 'used'
        ]);
        
        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => 'completed'
        ]);
    }
}
