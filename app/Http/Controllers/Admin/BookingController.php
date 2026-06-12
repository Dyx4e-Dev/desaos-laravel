<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class BookingController extends Controller
{
    use AuthorizesRequests;

    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', Booking::class);
        $bookings = $this->bookingService->getAdminBookings(Auth::user(), $request->all());
        return view('admin.bookings.index', compact('bookings'));
    }

    public function update(Request $request, Booking $booking)
    {
        $this->authorize('update', $booking);
        $status = $request->validate([
            'status' => 'required|in:confirmed,completed,cancelled'
        ])['status'];
        
        $booking->update(['status' => $status]);
        
        // Also sync transaction status appropriately if it was completed or cancelled
        if ($status === 'completed') {
            $booking->transaction()->update(['status' => 'success']);
        } elseif ($status === 'cancelled') {
            $booking->transaction()->update(['status' => 'failed']);
        }
        
        if (in_array($status, ['confirmed', 'completed'])) {
            app(\App\Services\QrTicketService::class)->generateTicketForBooking($booking);
        }
        
        return redirect()->back()->with('success', "Booking marked as $status.");
    }
}
