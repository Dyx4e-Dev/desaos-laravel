<x-public-layout>
    @section('title', 'My Tickets')

    <div class="bg-gray-50 py-16 min-h-screen">
        <div class="mx-auto max-w-3xl px-6 lg:px-8">
            <h1 class="text-3xl font-bold tracking-tight text-gray-900 mb-8">My Tickets</h1>
            
            <div class="space-y-4">
                @forelse($tickets as $ticket)
                    <a href="{{ route('tickets.show', $ticket->ticket_code) }}" class="block bg-white rounded-xl shadow-sm ring-1 ring-gray-200 hover:bg-gray-50 transition p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">{{ $ticket->booking->tourismPackage->name }}</h3>
                            <p class="text-sm text-gray-500 mt-1">Date: {{ \Carbon\Carbon::parse($ticket->booking->booking_date)->format('M d, Y') }} &middot; {{ $ticket->booking->participants }} Pax</p>
                            <p class="text-xs text-gray-400 mt-1 font-mono">{{ $ticket->ticket_code }}</p>
                        </div>
                        <div class="text-left sm:text-right flex flex-row sm:flex-col items-center sm:items-end justify-between">
                            @if($ticket->status === 'active')
                                <span class="inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">Active</span>
                            @else
                                <span class="inline-flex items-center rounded-md bg-gray-50 px-2 py-1 text-xs font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10">Used</span>
                            @endif
                            <span class="mt-0 sm:mt-2 text-indigo-600 font-medium text-sm">View Ticket &rarr;</span>
                        </div>
                    </a>
                @empty
                    <div class="text-center bg-white rounded-xl shadow-sm ring-1 ring-gray-200 py-12 px-6">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-semibold text-gray-900">No tickets found</h3>
                        <p class="mt-1 text-sm text-gray-500">You don't have any generated tickets yet. Check your bookings.</p>
                        <div class="mt-6">
                            <a href="{{ route('bookings.index') }}" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">View Bookings</a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-public-layout>
