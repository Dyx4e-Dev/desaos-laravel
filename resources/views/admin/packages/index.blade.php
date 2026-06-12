<x-dashboard-layout>
    <div class="sm:flex sm:items-center sm:justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">Tourism Packages</h1>
            <p class="mt-2 text-sm text-gray-500">Manage all tourism packages, pricing, and availability.</p>
        </div>
        <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
            <a href="{{ route('admin.packages.create') }}" class="block rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Add Package</a>
        </div>
    </div>

    @if (session('success'))
        <div class="rounded-md bg-green-50 p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                </div>
            </div>
        </div>
    @endif

    <!-- Filter and Search -->
    <div class="mb-6 flex flex-col sm:flex-row gap-4">
        <form method="GET" action="{{ route('admin.packages.index') }}" class="flex w-full gap-4 flex-wrap sm:flex-nowrap">
            <div class="flex-1 w-full sm:w-auto">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search packages..." class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
            </div>
            <div class="w-full sm:w-48">
                <select name="status" class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6">
                    <option value="">All Status</option>
                    <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="archived" {{ request('status') === 'archived' ? 'selected' : '' }}>Archived</option>
                    <option value="trashed" {{ request('status') === 'trashed' ? 'selected' : '' }}>Trashed</option>
                </select>
            </div>
            <div class="w-full sm:w-auto">
                <button type="submit" class="w-full rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Filter</button>
            </div>
        </form>
    </div>

    <div class="overflow-hidden bg-white shadow-sm ring-1 ring-gray-200 sm:rounded-xl">
        <ul role="list" class="divide-y divide-gray-200">
            @forelse($packages as $package)
            <li class="relative flex justify-between gap-x-6 px-4 py-5 hover:bg-gray-50 sm:px-6">
                <div class="flex min-w-0 gap-x-4">
                    @if($package->cover_image)
                        <img class="h-12 w-12 flex-none rounded-md object-cover bg-gray-50" src="{{ Storage::url($package->cover_image) }}" alt="">
                    @else
                        <div class="h-12 w-12 flex-none rounded-md bg-gray-100 flex items-center justify-center text-gray-400">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                        </div>
                    @endif
                    <div class="min-w-0 flex-auto">
                        <p class="text-sm font-semibold leading-6 text-gray-900">
                            <a href="{{ route('admin.packages.show', $package) }}">
                                <span class="absolute inset-x-0 -top-px bottom-0"></span>
                                {{ $package->name }}
                            </a>
                        </p>
                        <p class="mt-1 flex text-xs leading-5 text-gray-500">
                            {{ $package->category }} &middot; Rp {{ number_format($package->price, 0, ',', '.') }}
                        </p>
                    </div>
                </div>
                <div class="flex shrink-0 items-center gap-x-6">
                    <div class="hidden sm:flex sm:flex-col sm:items-end">
                        <p class="text-sm leading-6 text-gray-900">{{ $package->location }}</p>
                        <div class="mt-1 flex items-center gap-x-1.5">
                            @if($package->trashed())
                                <div class="flex-none rounded-full bg-red-500/20 p-1"><div class="h-1.5 w-1.5 rounded-full bg-red-500"></div></div>
                                <p class="text-xs leading-5 text-gray-500">Trashed</p>
                            @elseif($package->status === 'published')
                                <div class="flex-none rounded-full bg-emerald-500/20 p-1"><div class="h-1.5 w-1.5 rounded-full bg-emerald-500"></div></div>
                                <p class="text-xs leading-5 text-gray-500">Published</p>
                            @else
                                <div class="flex-none rounded-full bg-gray-500/20 p-1"><div class="h-1.5 w-1.5 rounded-full bg-gray-500"></div></div>
                                <p class="text-xs leading-5 text-gray-500">{{ ucfirst($package->status) }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="relative flex-none z-10 flex gap-2">
                        @if($package->trashed())
                            <form action="{{ route('admin.packages.restore', $package) }}" method="POST">
                                @csrf
                                <button type="submit" class="rounded-md bg-white px-2.5 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Restore</button>
                            </form>
                        @else
                            <a href="{{ route('admin.packages.edit', $package) }}" class="rounded-md bg-white px-2.5 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Edit</a>
                        @endif
                    </div>
                </div>
            </li>
            @empty
            <li>
                <div class="px-4 py-12">
                    <x-dashboard.empty-state 
                        title="No packages found" 
                        description="Get started by creating a new tourism package." 
                        icon='<svg class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>'
                        action='<a href="{{ route("admin.packages.create") }}" class="rounded-md bg-indigo-600 px-3.5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Add new package</a>'
                    />
                </div>
            </li>
            @endforelse
        </ul>
        @if($packages->hasPages())
            <div class="border-t border-gray-200 px-4 py-4 sm:px-6">
                {{ $packages->links() }}
            </div>
        @endif
    </div>
</x-dashboard-layout>
