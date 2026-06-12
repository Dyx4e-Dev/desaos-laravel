<x-public-layout>
    @section('title', $package->name)
    @section('meta_description', Str::limit($package->description, 160))

    <div class="bg-white">
        <!-- Hero Image -->
        <div class="relative w-full h-96 sm:h-[32rem]">
            @if($package->cover_image)
                <img src="{{ Storage::url($package->cover_image) }}" alt="{{ $package->name }}" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full bg-gray-200 flex items-center justify-center">
                    <span class="text-gray-400">No Image</span>
                </div>
            @endif
            <div class="absolute inset-0 bg-gray-900/30"></div>
            <div class="absolute bottom-0 left-0 right-0 p-6 lg:p-8 max-w-7xl mx-auto">
                <span class="inline-flex items-center rounded-full bg-indigo-500/80 px-3 py-1 text-sm font-medium text-white ring-1 ring-inset ring-indigo-500/20 backdrop-blur-sm">{{ $package->category }}</span>
                <h1 class="mt-4 text-4xl font-bold tracking-tight text-white sm:text-5xl">{{ $package->name }}</h1>
            </div>
        </div>

        <div class="mx-auto max-w-7xl px-6 lg:px-8 py-16">
            <div class="mx-auto grid max-w-2xl grid-cols-1 gap-x-8 gap-y-16 lg:max-w-none lg:grid-cols-3">
                <!-- Main Content -->
                <div class="lg:col-span-2">
                    <div class="text-base leading-7 text-gray-700">
                        <h2 class="text-2xl font-bold tracking-tight text-gray-900">About this package</h2>
                        <div class="mt-6 whitespace-pre-wrap">{{ $package->description }}</div>
                    </div>

                    <div class="mt-16">
                        <h2 class="text-2xl font-bold tracking-tight text-gray-900">Location</h2>
                        <div class="mt-6">
                            <p class="text-base leading-7 text-gray-700">{{ $package->location }}</p>
                        </div>
                    </div>
                </div>

                <!-- Sidebar Details -->
                <div class="lg:col-span-1">
                    <div class="rounded-2xl bg-gray-50 p-8 ring-1 ring-gray-200 sticky top-24">
                        <h3 class="text-xl font-bold tracking-tight text-gray-900">Package Details</h3>
                        <dl class="mt-6 space-y-6 text-sm leading-6 text-gray-600">
                            <div class="flex justify-between gap-x-4">
                                <dt class="text-gray-500">Price</dt>
                                <dd class="font-medium text-gray-900 text-lg">Rp {{ number_format($package->price, 0, ',', '.') }}</dd>
                            </div>
                            <div class="flex justify-between gap-x-4">
                                <dt class="text-gray-500">Duration</dt>
                                <dd class="font-medium text-gray-900">{{ $package->duration }}</dd>
                            </div>
                            <div class="flex justify-between gap-x-4">
                                <dt class="text-gray-500">Capacity</dt>
                                <dd class="font-medium text-gray-900">Up to {{ $package->capacity }} persons</dd>
                            </div>
                        </dl>
                        <div class="mt-8">
                            <a href="{{ route('bookings.create', $package->slug) }}" class="block w-full rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Book Now</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Packages -->
        @if($relatedPackages->isNotEmpty())
        <div class="bg-gray-50 py-16 border-t border-gray-200">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <h2 class="text-2xl font-bold tracking-tight text-gray-900">Similar Packages</h2>
                <div class="mx-auto mt-10 grid max-w-2xl grid-cols-1 gap-x-8 gap-y-16 lg:mx-0 lg:max-w-none lg:grid-cols-3">
                    @foreach($relatedPackages as $related)
                        <div class="group relative">
                            <div class="aspect-[4/3] w-full overflow-hidden rounded-2xl bg-gray-200">
                                @if($related->cover_image)
                                    <img src="{{ Storage::url($related->cover_image) }}" alt="" class="h-full w-full object-cover object-center group-hover:opacity-75">
                                @else
                                    <div class="h-full w-full bg-gray-100 flex items-center justify-center">
                                        <svg class="h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                    </div>
                                @endif
                            </div>
                            <h3 class="mt-4 text-sm text-gray-500">{{ $related->category }}</h3>
                            <p class="mt-1 text-lg font-semibold text-gray-900">
                                <a href="{{ route('packages.show', $related->slug) }}">
                                    <span class="absolute inset-0"></span>
                                    {{ $related->name }}
                                </a>
                            </p>
                            <p class="mt-1 text-sm font-medium text-gray-900">Rp {{ number_format($related->price, 0, ',', '.') }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>
</x-public-layout>
