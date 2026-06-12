<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\QrTicket;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Validation\ValidationException;

class QrTicketService
{
    public function generateTicketForBooking(Booking $booking)
    {
        // Ensure ticket doesn't already exist
        if ($booking->qrTicket) {
            return $booking->qrTicket;
        }

        $ticketCode = 'TKT-' . now()->format('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

        // Generate QR Image
        $qrImageContent = QrCode::size(300)->margin(2)->generate($ticketCode);
        $path = 'tickets/' . $ticketCode . '.svg';
        
        Storage::disk('public')->put($path, $qrImageContent);

        $ticket = QrTicket::create([
            'booking_id' => $booking->id,
            'ticket_code' => $ticketCode,
            'qr_image_path' => $path,
            'status' => 'active',
            'issued_at' => now(),
            'expired_at' => \Carbon\Carbon::parse($booking->booking_date)->endOfDay(),
        ]);

        return $ticket;
    }

    public function validateTicket($ticketCode, $user)
    {
        $ticket = QrTicket::with(['booking.tourismPackage', 'booking.customer'])->where('ticket_code', $ticketCode)->first();

        if (!$ticket) {
            throw ValidationException::withMessages(['ticket_code' => 'Invalid ticket code.']);
        }

        // Authorization check
        if ($user->isVillageAdmin() && $ticket->booking->tourismPackage->created_by !== $user->id) {
            throw ValidationException::withMessages(['ticket_code' => 'You are not authorized to scan this ticket.']);
        }

        if ($ticket->booking->status === 'cancelled' || $ticket->booking->status === 'failed') {
            throw ValidationException::withMessages(['ticket_code' => 'Associated booking is cancelled or failed.']);
        }

        if ($ticket->status === 'used') {
            throw ValidationException::withMessages(['ticket_code' => 'Ticket has already been used on ' . $ticket->checked_in_at->format('M d, Y H:i')]);
        }

        if ($ticket->expired_at && $ticket->expired_at->isPast()) {
            throw ValidationException::withMessages(['ticket_code' => 'Ticket is expired.']);
        }

        return $ticket;
    }

    public function checkInTicket(QrTicket $ticket)
    {
        if ($ticket->status === 'used' || ($ticket->expired_at && $ticket->expired_at->isPast())) {
            throw ValidationException::withMessages(['ticket_code' => 'Cannot check-in. Ticket is invalid, used, or expired.']);
        }

        $ticket->update([
            'status' => 'used',
            'checked_in_at' => now()
        ]);
        
        // Optionally update booking status to completed
        $ticket->booking->update(['status' => 'completed']);
        if ($ticket->booking->transaction) {
            $ticket->booking->transaction->update(['status' => 'success']);
        }

        return $ticket;
    }
}
