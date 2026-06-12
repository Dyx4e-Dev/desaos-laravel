@props(['title', 'value', 'icon', 'trend' => null, 'trendType' => 'up'])

<div class="relative overflow-hidden rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
    <dt>
        <div class="absolute rounded-md bg-indigo-50 p-3 text-indigo-600">
            {!! $icon !!}
        </div>
        <p class="ml-16 text-sm font-medium text-gray-500">{{ $title }}</p>
    </dt>
    <dd class="ml-16 flex items-baseline pb-1 sm:pb-2">
        <p class="text-2xl font-semibold text-gray-900">{{ $value }}</p>
        
        @if($trend)
            @if($trendType === 'up')
                <p class="ml-2 flex items-baseline text-sm font-semibold text-green-600">
                    <svg class="h-5 w-5 shrink-0 self-center text-green-500" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M10 17a.75.75 0 01-.75-.75V5.612L5.29 9.77a.75.75 0 01-1.08-1.04l5.25-5.5a.75.75 0 011.08 0l5.25 5.5a.75.75 0 11-1.08 1.04l-3.96-4.158V16.25A.75.75 0 0110 17z" clip-rule="evenodd" />
                    </svg>
                    {{ $trend }}
                </p>
            @else
                <p class="ml-2 flex items-baseline text-sm font-semibold text-red-600">
                    <svg class="h-5 w-5 shrink-0 self-center text-red-500" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M10 3a.75.75 0 01.75.75v10.638l3.96-4.158a.75.75 0 111.08 1.04l-5.25 5.5a.75.75 0 01-1.08 0l-5.25-5.5a.75.75 0 111.08-1.04l3.96 4.158V3.75A.75.75 0 0110 3z" clip-rule="evenodd" />
                    </svg>
                    {{ $trend }}
                </p>
            @endif
        @endif
    </dd>
</div>
