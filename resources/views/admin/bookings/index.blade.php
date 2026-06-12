<x-dashboard-layout>
    <div class="sm:flex sm:items-center sm:justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">Booking Management</h1>
            <p class="mt-2 text-sm text-gray-500">Manage all customer bookings and statuses.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="rounded-md bg-green-50 p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                </div>
            </div>
        </div>
    @endif

    <!-- Filter and Search -->
    <div class="mb-6 flex flex-col sm:flex-row gap-4">
        <form method="GET" action="{{ route('admin.bookings.index') }}" class="flex w-full gap-4 flex-wrap sm:flex-nowrap">
            <div class="flex-1 w-full sm:w-auto">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by booking code or customer name..." class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
            </div>
            <div class="w-full sm:w-48">
                <select name="status" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                    <option value="">All Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <div class="w-full sm:w-auto">
                <button type="submit" class="w-full rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Filter</button>
            </div>
        </form>
    </div>

    <div class="overflow-hidden bg-white shadow-sm ring-1 ring-gray-200 sm:rounded-xl">
        <ul role="list" class="divide-y divide-gray-200">
            @forelse($bookings as $booking)
            <li class="relative flex flex-col sm:flex-row justify-between gap-x-6 px-4 py-5 hover:bg-gray-50 sm:px-6">
                <div class="flex min-w-0 gap-x-4">
                    <div class="min-w-0 flex-auto">
                        <p class="text-sm font-semibold leading-6 text-gray-900">
                            {{ $booking->booking_code }} - {{ optional($booking->customer)->name }}
                        </p>
                        <p class="mt-1 flex text-xs leading-5 text-gray-500">
                            Package: {{ optional($booking->tourismPackage)->name }} &middot; Date: {{ \Carbon\Carbon::parse($booking->booking_date)->format('M d, Y') }}
                        </p>
                        <p class="mt-1 text-sm font-medium text-indigo-600">
                            Total: Rp {{ number_format($booking->total_price, 0, ',', '.') }} ({{ $booking->participants }} pax)
                        </p>
                    </div>
                </div>
                <div class="flex shrink-0 items-center gap-x-6 mt-4 sm:mt-0">
                    <div class="flex items-center gap-x-1.5">
                        <span class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium ring-1 ring-inset 
                            {{ $booking->status === 'completed' ? 'bg-green-50 text-green-700 ring-green-600/20' : '' }}
                            {{ $booking->status === 'confirmed' ? 'bg-blue-50 text-blue-700 ring-blue-600/20' : '' }}
                            {{ $booking->status === 'pending' ? 'bg-yellow-50 text-yellow-800 ring-yellow-600/20' : '' }}
                            {{ $booking->status === 'cancelled' || $booking->status === 'failed' ? 'bg-red-50 text-red-700 ring-red-600/10' : '' }}
                        ">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </div>
                    <div class="relative flex-none z-10 flex gap-2">
                        @if($booking->status === 'pending')
                            <form action="{{ route('admin.bookings.update', $booking) }}" method="POST">
                                @csrf @method('PUT')
                                <input type="hidden" name="status" value="confirmed">
                                <button type="submit" class="rounded-md bg-indigo-600 px-2.5 py-1.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">Confirm</button>
                            </form>
                            <form action="{{ route('admin.bookings.update', $booking) }}" method="POST">
                                @csrf @method('PUT')
                                <input type="hidden" name="status" value="cancelled">
                                <button type="submit" class="rounded-md bg-white px-2.5 py-1.5 text-sm font-semibold text-red-600 shadow-sm ring-1 ring-inset ring-red-300 hover:bg-red-50">Cancel</button>
                            </form>
                        @elseif($booking->status === 'confirmed')
                            <form action="{{ route('admin.bookings.update', $booking) }}" method="POST">
                                @csrf @method('PUT')
                                <input type="hidden" name="status" value="completed">
                                <button type="submit" class="rounded-md bg-green-600 px-2.5 py-1.5 text-sm font-semibold text-white shadow-sm hover:bg-green-500">Complete</button>
                            </form>
                        @endif
                    </div>
                </div>
            </li>
            @empty
            <li>
                <div class="px-4 py-12">
                    <x-dashboard.empty-state 
                        title="No bookings found" 
                        description="There are currently no bookings matching your criteria." 
                        icon='<svg class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>'
                    />
                </div>
            </li>
            @endforelse
        </ul>
        @if($bookings->hasPages())
            <div class="border-t border-gray-200 px-4 py-4 sm:px-6">
                {{ $bookings->links() }}
            </div>
        @endif
    </div>
</x-dashboard-layout>
