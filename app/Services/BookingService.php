<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\TourismPackage;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class BookingService
{
    /**
     * Creates a booking and its associated transaction.
     */
    public function createBooking(TourismPackage $package, array $data, $user)
    {
        $bookingDate = Carbon::parse($data['booking_date']);
        
        // 1. Validation: Date >= Today
        if ($bookingDate->startOfDay()->lt(now()->startOfDay())) {
            throw ValidationException::withMessages(['booking_date' => 'Booking date cannot be in the past.']);
        }

        // 2. Validation: Participants bounds
        if ($data['participants'] <= 0 || $data['participants'] > $package->capacity) {
            throw ValidationException::withMessages(['participants' => 'Invalid number of participants. Maximum allowed is ' . $package->capacity . '.']);
        }

        // 3. Validation: Prevent Overbooking
        $existingParticipants = Booking::where('tourism_package_id', $package->id)
            ->whereDate('booking_date', $bookingDate)
            ->whereIn('status', ['pending', 'confirmed', 'completed'])
            ->sum('participants');

        if (($existingParticipants + $data['participants']) > $package->capacity) {
            throw ValidationException::withMessages(['participants' => 'Not enough capacity available for this date. Remaining slots: ' . max(0, $package->capacity - $existingParticipants)]);
        }

        return DB::transaction(function () use ($package, $data, $user) {
            // Price Engine
            $unitPrice = $package->price;
            $subtotal = $unitPrice * $data['participants'];
            $tax = $subtotal * 0.11; // 11% tax
            $discount = 0;
            $finalAmount = $subtotal + $tax - $discount;

            // Generate Booking with Snapshot Pricing
            $booking = Booking::create([
                'booking_code' => 'BKG-' . strtoupper(uniqid()),
                'customer_id' => $user->id,
                'tourism_package_id' => $package->id,
                'booking_date' => $data['booking_date'],
                'participants' => $data['participants'],
                'unit_price' => $unitPrice,
                'total_price' => $finalAmount,
                'status' => 'pending',
            ]);

            // Generate Transaction
            Transaction::create([
                'transaction_reference' => 'TRX-' . now()->format('Ymd') . '-' . strtoupper(substr(uniqid(), -4)),
                'booking_id' => $booking->id,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'discount' => $discount,
                'final_amount' => $finalAmount,
                'payment_method' => 'bank_transfer', // Default placeholder for now
                'status' => 'pending',
            ]);

            return $booking;
        });
    }

    /**
     * Admin fetching logic.
     */
    public function getAdminBookings($user, $filters = [])
    {
        $query = Booking::with(['customer', 'tourismPackage', 'transaction'])->latest();

        if ($user->isVillageAdmin()) {
            $query->whereHas('tourismPackage', function ($q) use ($user) {
                $q->where('created_by', $user->id);
            });
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('booking_code', 'like', '%' . $search . '%')
                  ->orWhereHas('customer', function($q2) use ($search) {
                      $q2->where('name', 'like', '%' . $search . '%');
                  })
                  ->orWhereHas('tourismPackage', function($q3) use ($search) {
                      $q3->where('name', 'like', '%' . $search . '%');
                  });
            });
        }

        return $query->paginate(10);
    }
}
