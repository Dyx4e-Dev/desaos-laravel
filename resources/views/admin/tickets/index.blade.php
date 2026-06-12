<x-dashboard-layout>
    <div class="sm:flex sm:items-center sm:justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">Ticket Management</h1>
            <p class="mt-2 text-sm text-gray-500">View generated QR tickets and their statuses.</p>
        </div>
        <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
            <a href="{{ route('admin.tickets.scan') }}" class="block rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Scan QR Ticket</a>
        </div>
    </div>

    <!-- Filter and Search -->
    <div class="mb-6 flex flex-col sm:flex-row gap-4">
        <form method="GET" action="{{ route('admin.tickets.index') }}" class="flex w-full gap-4 flex-wrap sm:flex-nowrap">
            <div class="flex-1 w-full sm:w-auto">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by ticket code or customer name..." class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
            </div>
            <div class="w-full sm:w-auto">
                <button type="submit" class="w-full rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Search</button>
            </div>
        </form>
    </div>

    <div class="overflow-hidden bg-white shadow-sm ring-1 ring-gray-200 sm:rounded-xl">
        <ul role="list" class="divide-y divide-gray-200">
            @forelse($tickets as $ticket)
            <li class="relative flex flex-col sm:flex-row justify-between gap-x-6 px-4 py-5 hover:bg-gray-50 sm:px-6">
                <div class="flex min-w-0 gap-x-4 items-center">
                    <img src="{{ Storage::url($ticket->qr_image_path) }}" alt="" class="h-12 w-12 flex-none bg-gray-50 border border-gray-200 rounded object-contain p-1">
                    <div class="min-w-0 flex-auto">
                        <p class="text-sm font-semibold leading-6 text-gray-900 font-mono">
                            {{ $ticket->ticket_code }}
                        </p>
                        <p class="mt-1 flex text-xs leading-5 text-gray-500">
                            Package: {{ optional($ticket->booking->tourismPackage)->name }} &middot; Customer: {{ optional($ticket->booking->customer)->name }}
                        </p>
                    </div>
                </div>
                <div class="flex shrink-0 items-center gap-x-6 mt-4 sm:mt-0">
                    <div class="flex flex-col items-end gap-x-1.5">
                        <span class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium ring-1 ring-inset 
                            {{ $ticket->status === 'active' ? 'bg-green-50 text-green-700 ring-green-600/20' : 'bg-gray-50 text-gray-600 ring-gray-500/10' }}
                        ">
                            {{ ucfirst($ticket->status) }}
                        </span>
                        @if($ticket->status === 'used')
                            <p class="text-xs text-gray-400 mt-1">Used on: {{ optional($ticket->checked_in_at)->format('M d, H:i') }}</p>
                        @endif
                    </div>
                </div>
            </li>
            @empty
            <li>
                <div class="px-4 py-12">
                    <x-dashboard.empty-state 
                        title="No tickets found" 
                        description="There are currently no tickets matching your criteria." 
                        icon='<svg class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" /></svg>'
                    />
                </div>
            </li>
            @endforelse
        </ul>
        @if($tickets->hasPages())
            <div class="border-t border-gray-200 px-4 py-4 sm:px-6">
                {{ $tickets->links() }}
            </div>
        @endif
    </div>
</x-dashboard-layout>
