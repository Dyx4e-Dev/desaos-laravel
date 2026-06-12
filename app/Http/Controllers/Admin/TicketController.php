<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QrTicket;
use App\Services\QrTicketService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class TicketController extends Controller
{
    use AuthorizesRequests;

    protected $ticketService;

    public function __construct(QrTicketService $ticketService)
    {
        $this->ticketService = $ticketService;
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', QrTicket::class);

        $query = QrTicket::with(['booking.tourismPackage', 'booking.customer'])->latest();

        if (Auth::user()->isVillageAdmin()) {
            $query->whereHas('booking.tourismPackage', function ($q) {
                $q->where('created_by', Auth::id());
            });
        }

        if ($request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('ticket_code', 'like', "%{$search}%")
                  ->orWhereHas('booking', function($q2) use ($search) {
                      $q2->where('booking_code', 'like', "%{$search}%")
                        ->orWhereHas('customer', function($q3) use ($search) {
                            $q3->where('name', 'like', "%{$search}%");
                        });
                  });
            });
        }

        $tickets = $query->paginate(10);
        return view('admin.tickets.index', compact('tickets'));
    }

    public function scan()
    {
        $this->authorize('scan', QrTicket::class);
        return view('admin.tickets.scan');
    }

    public function validateTicket(Request $request)
    {
        $this->authorize('scan', QrTicket::class);
        $request->validate(['ticket_code' => 'required|string']);

        try {
            $ticket = $this->ticketService->validateTicket($request->ticket_code, Auth::user());
            return response()->json([
                'valid' => true,
                'ticket' => [
                    'code' => $ticket->ticket_code,
                    'package' => $ticket->booking->tourismPackage->name,
                    'customer' => $ticket->booking->customer->name,
                    'participants' => $ticket->booking->participants,
                    'status' => $ticket->status,
                    'id' => $ticket->id,
                ]
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'valid' => false,
                'message' => collect($e->errors())->first()[0]
            ], 422);
        }
    }

    public function checkIn(Request $request, QrTicket $ticket)
    {
        $this->authorize('scan', QrTicket::class);
        
        try {
            $this->ticketService->checkInTicket($ticket);
            return redirect()->back()->with('success', 'Ticket successfully checked in and marked as used.');
        } catch (ValidationException $e) {
            return redirect()->back()->withErrors($e->errors());
        }
    }
}
