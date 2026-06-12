<x-public-layout>
    @section('title', 'Welcome to DesaOS')
    
    <!-- Hero section -->
    <div class="relative isolate pt-14 dark:bg-gray-900">
        <svg class="absolute inset-0 -z-10 h-full w-full stroke-gray-200 [mask-image:radial-gradient(100%_100%_at_top_right,white,transparent)]" aria-hidden="true">
            <defs>
                <pattern id="83fd4e5a-9d52-42fc-97b6-718e5d7ee527" width="200" height="200" x="50%" y="-1" patternUnits="userSpaceOnUse">
                    <path d="M100 200V.5M.5 .5H200" fill="none" />
                </pattern>
            </defs>
            <rect width="100%" height="100%" stroke-width="0" fill="url(#83fd4e5a-9d52-42fc-97b6-718e5d7ee527)" />
        </svg>
        <div class="py-24 sm:py-32 lg:pb-40">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <h1 class="text-4xl font-bold tracking-tight text-gray-900 sm:text-6xl">Discover Authentic Village Tourism</h1>
                    <p class="mt-6 text-lg leading-8 text-gray-600">Experience culture, nature, and adventure. Book unique tourism packages and comfortable homestays directly with the local community.</p>
                    <div class="mt-10 flex items-center justify-center gap-x-6">
                        <a href="{{ route('packages.index') }}" class="rounded-md bg-indigo-600 px-3.5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Explore Packages</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Featured Packages section -->
    <div class="mx-auto max-w-7xl px-6 lg:px-8 mt-16 sm:mt-24">
        <div class="mx-auto max-w-2xl text-center">
            <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">Featured Packages</h2>
            <p class="mt-2 text-lg leading-8 text-gray-600">Handpicked experiences just for you.</p>
        </div>
        <div class="mx-auto mt-16 grid max-w-2xl grid-cols-1 gap-x-8 gap-y-20 lg:mx-0 lg:max-w-none lg:grid-cols-3">
            @foreach($featuredPackages as $package)
            <article class="flex flex-col items-start justify-between rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-200 transition hover:shadow-md">
                <div class="relative w-full">
                    @if($package->cover_image)
                        <img src="{{ Storage::url($package->cover_image) }}" alt="" class="aspect-[16/9] w-full rounded-2xl bg-gray-100 object-cover sm:aspect-[2/1] lg:aspect-[3/2]">
                    @else
                        <div class="aspect-[16/9] w-full rounded-2xl bg-gray-100 flex items-center justify-center sm:aspect-[2/1] lg:aspect-[3/2]">
                            <svg class="h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                        </div>
                    @endif
                    <div class="absolute inset-0 rounded-2xl ring-1 ring-inset ring-gray-900/10"></div>
                </div>
                <div class="max-w-xl w-full">
                    <div class="mt-8 flex items-center gap-x-4 text-xs">
                        <span class="text-gray-500">{{ $package->duration }}</span>
                        <a href="#" class="relative z-10 rounded-full bg-indigo-50 px-3 py-1.5 font-medium text-indigo-600 hover:bg-indigo-100">{{ $package->category }}</a>
                    </div>
                    <div class="group relative">
                        <h3 class="mt-3 text-lg font-semibold leading-6 text-gray-900 group-hover:text-gray-600">
                            <a href="{{ route('packages.show', $package->slug) }}">
                                <span class="absolute inset-0"></span>
                                {{ $package->name }}
                            </a>
                        </h3>
                        <p class="mt-5 line-clamp-3 text-sm leading-6 text-gray-600">{{ $package->description }}</p>
                    </div>
                    <div class="mt-6 flex border-t border-gray-900/5 pt-6">
                        <div class="relative flex items-center gap-x-4">
                            <div class="text-sm leading-6">
                                <p class="font-semibold text-gray-900">
                                    Rp {{ number_format($package->price, 0, ',', '.') }}
                                </p>
                                <p class="text-gray-600">per pax</p>
                            </div>
                        </div>
                    </div>
                </div>
            </article>
            @endforeach
        </div>
        <div class="mt-16 flex justify-center">
            <a href="{{ route('packages.index') }}" class="text-sm font-semibold leading-6 text-indigo-600 hover:text-indigo-500">View all packages <span aria-hidden="true">&rarr;</span></a>
        </div>
    </div>
</x-public-layout>
