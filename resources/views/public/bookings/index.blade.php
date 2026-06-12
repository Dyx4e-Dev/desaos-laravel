<x-public-layout>
    @section('title', 'My Bookings')

    <div class="bg-gray-50 py-16 min-h-screen">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <h1 class="text-3xl font-bold tracking-tight text-gray-900 mb-8">My Bookings</h1>
            
            <div class="bg-white shadow-sm ring-1 ring-gray-200 sm:rounded-xl overflow-hidden">
                <ul role="list" class="divide-y divide-gray-200">
                    @forelse($bookings as $booking)
                    <li class="relative flex justify-between gap-x-6 px-4 py-5 hover:bg-gray-50 sm:px-6">
                        <div class="flex min-w-0 gap-x-4">
                            @if($booking->tourismPackage->cover_image)
                                <img class="h-16 w-16 flex-none rounded-lg object-cover bg-gray-50" src="{{ Storage::url($booking->tourismPackage->cover_image) }}" alt="">
                            @else
                                <div class="h-16 w-16 flex-none rounded-lg bg-gray-100 flex items-center justify-center text-gray-400">
                                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                </div>
                            @endif
                            <div class="min-w-0 flex-auto">
                                <p class="text-sm font-semibold leading-6 text-gray-900">
                                    <a href="{{ route('bookings.show', $booking->booking_code) }}">
                                        <span class="absolute inset-x-0 -top-px bottom-0"></span>
                                        {{ $booking->tourismPackage->name }}
                                    </a>
                                </p>
                                <p class="mt-1 flex text-xs leading-5 text-gray-500">
                                    Code: {{ $booking->booking_code }} &middot; Date: {{ \Carbon\Carbon::parse($booking->booking_date)->format('M d, Y') }}
                                </p>
                                <p class="mt-1 text-sm font-medium text-indigo-600">
                                    Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                        <div class="flex shrink-0 items-center gap-x-6">
                            <div class="hidden sm:flex sm:flex-col sm:items-end">
                                <p class="text-sm leading-6 text-gray-900">{{ $booking->participants }} Persons</p>
                                <div class="mt-1 flex items-center gap-x-1.5">
                                    @if($booking->status === 'completed')
                                        <div class="flex-none rounded-full bg-emerald-500/20 p-1"><div class="h-1.5 w-1.5 rounded-full bg-emerald-500"></div></div>
                                        <p class="text-xs leading-5 text-gray-500">Completed</p>
                                    @elseif($booking->status === 'confirmed')
                                        <div class="flex-none rounded-full bg-blue-500/20 p-1"><div class="h-1.5 w-1.5 rounded-full bg-blue-500"></div></div>
                                        <p class="text-xs leading-5 text-gray-500">Confirmed</p>
                                    @elseif($booking->status === 'cancelled' || $booking->status === 'failed')
                                        <div class="flex-none rounded-full bg-red-500/20 p-1"><div class="h-1.5 w-1.5 rounded-full bg-red-500"></div></div>
                                        <p class="text-xs leading-5 text-gray-500">{{ ucfirst($booking->status) }}</p>
                                    @else
                                        <div class="flex-none rounded-full bg-yellow-500/20 p-1"><div class="h-1.5 w-1.5 rounded-full bg-yellow-500"></div></div>
                                        <p class="text-xs leading-5 text-gray-500">Pending</p>
                                    @endif
                                </div>
                            </div>
                            <svg class="h-5 w-5 flex-none text-gray-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </li>
                    @empty
                    <li class="px-4 py-12 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-semibold text-gray-900">No bookings</h3>
                        <p class="mt-1 text-sm text-gray-500">You haven't made any bookings yet.</p>
                        <div class="mt-6">
                            <a href="{{ route('packages.index') }}" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Explore Packages</a>
                        </div>
                    </li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</x-public-layout>
