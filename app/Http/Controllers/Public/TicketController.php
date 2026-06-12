<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\QrTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class TicketController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $tickets = QrTicket::whereHas('booking', function ($q) {
            $q->where('customer_id', Auth::id());
        })->with(['booking.tourismPackage'])->latest('issued_at')->get();

        return view('public.tickets.index', compact('tickets'));
    }

    public function show($ticket_code)
    {
        $ticket = QrTicket::with(['booking.tourismPackage'])->where('ticket_code', $ticket_code)->firstOrFail();
        $this->authorize('view', $ticket);

        return view('public.tickets.show', compact('ticket'));
    }
}
