@props(['title', 'description', 'icon'])

<div class="text-center py-12 rounded-xl bg-gray-50 shadow-sm ring-1 ring-gray-200 border-dashed border-2 border-gray-300">
    <div class="mx-auto flex items-center justify-center h-12 w-12 text-gray-400">
        {!! $icon !!}
    </div>
    <h3 class="mt-2 text-sm font-semibold text-gray-900">{{ $title }}</h3>
    <p class="mt-1 text-sm text-gray-500">{{ $description }}</p>
    @if(isset($action))
        <div class="mt-6">
            {{ $action }}
        </div>
    @endif
</div>
