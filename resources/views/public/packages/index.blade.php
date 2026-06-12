<x-public-layout>
    @section('title', 'Explore Tourism Packages')

    <div class="pt-24 pb-16 sm:pt-32 sm:pb-24 lg:pb-32">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <h1 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">Explore Tourism Packages</h1>
                <p class="mt-4 text-lg leading-8 text-gray-600">Find the perfect experience for your next trip.</p>
            </div>

            <!-- Search and Filter -->
            <div class="mx-auto mt-10 max-w-xl">
                <form method="GET" action="{{ route('packages.index') }}" class="flex flex-col sm:flex-row gap-4">
                    <div class="flex-1">
                        <label for="search" class="sr-only">Search</label>
                        <input type="text" name="search" id="search" value="{{ request('search') }}" class="block w-full rounded-md border-0 py-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" placeholder="Search by name or location">
                    </div>
                    <div>
                        <label for="category" class="sr-only">Category</label>
                        <select id="category" name="category" class="block w-full rounded-md border-0 py-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                            <option value="">All Categories</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Filter</button>
                </form>
            </div>

            <!-- Grid -->
            @if($packages->isEmpty())
                <div class="mx-auto mt-16 max-w-2xl text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                    <h3 class="mt-2 text-sm font-semibold text-gray-900">No packages found</h3>
                    <p class="mt-1 text-sm text-gray-500">Try adjusting your search or filter criteria.</p>
                </div>
            @else
                <div class="mx-auto mt-16 grid max-w-2xl grid-cols-1 gap-x-8 gap-y-20 lg:mx-0 lg:max-w-none lg:grid-cols-3">
                    @foreach($packages as $package)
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
                                    <a href="{{ route('packages.index', ['category' => $package->category]) }}" class="relative z-10 rounded-full bg-indigo-50 px-3 py-1.5 font-medium text-indigo-600 hover:bg-indigo-100">{{ $package->category }}</a>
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
                                <div class="mt-6 flex items-center justify-between border-t border-gray-900/5 pt-6 w-full">
                                    <div class="text-sm leading-6">
                                        <p class="font-semibold text-gray-900">
                                            Rp {{ number_format($package->price, 0, ',', '.') }}
                                        </p>
                                    </div>
                                    <div class="text-sm text-gray-500">
                                        {{ $package->location }}
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
                
                @if($packages->hasPages())
                    <div class="mt-16">
                        {{ $packages->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</x-public-layout>
