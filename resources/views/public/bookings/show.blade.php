<x-public-layout>
    @section('title', 'Booking ' . $booking->booking_code)

    <div class="bg-gray-50 py-16 min-h-screen">
        <div class="mx-auto max-w-3xl px-6 lg:px-8">
            <div class="bg-white p-8 rounded-2xl shadow-sm ring-1 ring-gray-200">
                <div class="text-center">
                    <svg class="mx-auto h-12 w-12 text-green-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <h2 class="mt-4 text-2xl font-bold tracking-tight text-gray-900">Booking Created Successfully!</h2>
                    <p class="mt-2 text-sm text-gray-500">Your reservation code is <strong class="text-gray-900">{{ $booking->booking_code }}</strong>.</p>
                </div>

                <div class="mt-10 border-t border-gray-200 pt-8">
                    <h3 class="text-lg font-medium leading-6 text-gray-900">Booking Summary</h3>
                    <dl class="mt-4 space-y-6 text-sm text-gray-600">
                        <div class="flex justify-between">
                            <dt>Package</dt>
                            <dd class="font-medium text-gray-900">{{ $booking->tourismPackage->name }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt>Date</dt>
                            <dd class="font-medium text-gray-900">{{ \Carbon\Carbon::parse($booking->booking_date)->format('F j, Y') }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt>Participants</dt>
                            <dd class="font-medium text-gray-900">{{ $booking->participants }} Persons</dd>
                        </div>
                        <div class="flex justify-between border-t border-gray-200 pt-4">
                            <dt>Subtotal</dt>
                            <dd class="font-medium text-gray-900">Rp {{ number_format($booking->transaction->amount, 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt>Tax (11%)</dt>
                            <dd class="font-medium text-gray-900">Rp {{ number_format($booking->transaction->tax, 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex justify-between border-t border-gray-200 pt-4 text-base font-bold">
                            <dt class="text-gray-900">Total Amount</dt>
                            <dd class="text-indigo-600">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="mt-10 flex flex-col sm:flex-row justify-center gap-4">
                    <a href="{{ route('bookings.index') }}" class="rounded-md bg-white px-4 py-2.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">View My Bookings</a>
                    <!-- Placeholder for Phase 5 / Payment -->
                    <button type="button" disabled class="rounded-md bg-indigo-300 px-4 py-2.5 text-sm font-semibold text-white shadow-sm cursor-not-allowed">Proceed to Payment (Soon)</button>
                </div>
            </div>
        </div>
    </div>
</x-public-layout>
