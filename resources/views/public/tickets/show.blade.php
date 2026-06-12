<x-public-layout>
    @section('title', 'Ticket ' . $ticket->ticket_code)

    <div class="bg-gray-50 py-16 min-h-screen">
        <div class="mx-auto max-w-sm px-4 lg:px-8">
            <div class="bg-white rounded-2xl shadow-lg ring-1 ring-gray-200 overflow-hidden">
                <!-- Top Section -->
                <div class="bg-indigo-600 px-6 py-8 text-center text-white relative">
                    <h2 class="text-xl font-bold tracking-tight">{{ $ticket->booking->tourismPackage->name }}</h2>
                    <p class="mt-2 text-sm text-indigo-200">{{ \Carbon\Carbon::parse($ticket->booking->booking_date)->format('l, F j, Y') }}</p>
                    
                    <!-- Notches for ticket design -->
                    <div class="absolute -bottom-3 -left-3 h-6 w-6 rounded-full bg-gray-50"></div>
                    <div class="absolute -bottom-3 -right-3 h-6 w-6 rounded-full bg-gray-50"></div>
                </div>

                <!-- QR Section -->
                <div class="px-6 py-8 text-center border-b border-dashed border-gray-300 relative">
                    <div class="inline-block p-4 bg-white border border-gray-100 rounded-xl shadow-sm mb-4">
                        <img src="{{ Storage::url($ticket->qr_image_path) }}" alt="QR Code" class="h-48 w-48 object-contain">
                    </div>
                    <p class="text-sm tracking-widest text-gray-500 font-mono">{{ $ticket->ticket_code }}</p>
                    
                    @if($ticket->status === 'active')
                        <span class="mt-4 inline-flex items-center rounded-full bg-green-50 px-3 py-1 text-sm font-medium text-green-700 ring-1 ring-inset ring-green-600/20">Valid Ticket</span>
                    @elseif($ticket->status === 'used')
                        <span class="mt-4 inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-sm font-medium text-gray-600 ring-1 ring-inset ring-gray-500/10">Used on {{ optional($ticket->checked_in_at)->format('M d, H:i') }}</span>
                    @endif
                </div>

                <!-- Bottom Section -->
                <div class="bg-gray-50 px-6 py-6">
                    <dl class="grid grid-cols-2 gap-y-4 text-sm">
                        <div>
                            <dt class="text-gray-500 text-xs uppercase tracking-wide">Participants</dt>
                            <dd class="mt-1 font-medium text-gray-900">{{ $ticket->booking->participants }} Persons</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500 text-xs uppercase tracking-wide">Customer</dt>
                            <dd class="mt-1 font-medium text-gray-900">{{ Auth::user()->name }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
            
            <div class="mt-8 text-center">
                <a href="{{ route('tickets.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-500">&larr; Back to my tickets</a>
            </div>
        </div>
    </div>
</x-public-layout>
