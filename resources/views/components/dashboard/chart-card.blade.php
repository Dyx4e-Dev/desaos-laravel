@props(['title'])

<div class="rounded-xl bg-white shadow-sm ring-1 ring-gray-200">
    <div class="border-b border-gray-200 px-6 py-5">
        <h3 class="text-base font-semibold leading-6 text-gray-900">{{ $title }}</h3>
    </div>
    <div class="px-6 py-6 min-h-[300px]">
        {{ $slot }}
    </div>
</div>
