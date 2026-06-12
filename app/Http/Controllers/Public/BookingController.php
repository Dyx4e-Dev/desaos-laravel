<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\TourismPackage;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class BookingController extends Controller
{
    use AuthorizesRequests;

    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    public function index()
    {
        $bookings = Booking::where('customer_id', Auth::id())
            ->with(['tourismPackage', 'transaction'])
            ->latest()
            ->get();
            
        return view('public.bookings.index', compact('bookings'));
    }

    public function create(TourismPackage $package)
    {
        if ($package->status !== 'published') {
            abort(404);
        }
        return view('public.bookings.create', compact('package'));
    }

    public function store(StoreBookingRequest $request, TourismPackage $package)
    {
        if ($package->status !== 'published') {
            abort(404);
        }

        try {
            $booking = $this->bookingService->createBooking($package, $request->validated(), Auth::user());
            return redirect()->route('bookings.show', $booking->booking_code)->with('success', 'Booking created successfully!');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }
    }

    public function show($booking_code)
    {
        $booking = Booking::where('booking_code', $booking_code)
            ->with(['tourismPackage', 'transaction'])
            ->firstOrFail();
            
        $this->authorize('view', $booking);
        
        return view('public.bookings.show', compact('booking'));
    }
}
