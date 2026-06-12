<x-public-layout>
    @section('title', 'Book ' . $package->name)

    <div class="bg-gray-50 py-16 min-h-screen">
        <div class="mx-auto max-w-3xl px-6 lg:px-8">
            <h1 class="text-3xl font-bold tracking-tight text-gray-900 mb-8">Confirm your booking</h1>
            
            <form action="{{ route('bookings.store', $package->id) }}" method="POST" class="bg-white p-8 rounded-2xl shadow-sm ring-1 ring-gray-200">
                @csrf
                
                @if ($errors->any())
                    <div class="rounded-md bg-red-50 p-4 mb-6">
                        <div class="flex">
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-red-800">There were errors with your submission</h3>
                                <div class="mt-2 text-sm text-red-700">
                                    <ul role="list" class="list-disc space-y-1 pl-5">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="grid grid-cols-1 gap-y-6 sm:grid-cols-2 sm:gap-x-8">
                    <div class="sm:col-span-2 border-b border-gray-200 pb-6 mb-2 flex items-center gap-4">
                        @if($package->cover_image)
                            <img src="{{ Storage::url($package->cover_image) }}" alt="" class="h-16 w-16 rounded-lg object-cover">
                        @endif
                        <div>
                            <h3 class="text-lg font-medium leading-6 text-gray-900">{{ $package->name }}</h3>
                            <p class="mt-1 text-sm text-gray-500">Rp {{ number_format($package->price, 0, ',', '.') }} per person</p>
                        </div>
                    </div>

                    <div>
                        <label for="booking_date" class="block text-sm font-medium text-gray-700">Booking Date</label>
                        <div class="mt-1">
                            <input type="date" name="booking_date" id="booking_date" value="{{ old('booking_date', now()->addDay()->format('Y-m-d')) }}" min="{{ now()->format('Y-m-d') }}" required class="block w-full rounded-md border-0 py-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                        </div>
                    </div>

                    <div>
                        <label for="participants" class="block text-sm font-medium text-gray-700">Number of Participants</label>
                        <div class="mt-1">
                            <input type="number" name="participants" id="participants" value="{{ old('participants', 1) }}" min="1" max="{{ $package->capacity }}" required class="block w-full rounded-md border-0 py-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Max capacity is {{ $package->capacity }} persons.</p>
                    </div>
                </div>

                <div class="mt-8 pt-6 border-t border-gray-200">
                    <button type="submit" class="w-full rounded-md border border-transparent bg-indigo-600 py-3 px-4 text-base font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">Proceed to Booking</button>
                </div>
            </form>
        </div>
    </div>
</x-public-layout>
