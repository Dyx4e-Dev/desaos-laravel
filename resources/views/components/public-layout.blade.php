<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'DesaOS')) - DesaOS</title>
    <meta name="description" content="@yield('meta_description', 'Experience the best tourism village in Indonesia with DesaOS.')">
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased bg-white">
    <header class="absolute inset-x-0 top-0 z-50">
        <nav class="flex items-center justify-between p-6 lg:px-8" aria-label="Global">
            <div class="flex lg:flex-1">
                <a href="{{ route('home') }}" class="-m-1.5 p-1.5">
                    <span class="sr-only">DesaOS</span>
                    <span class="text-2xl font-bold tracking-tight text-indigo-600">DesaOS</span>
                </a>
            </div>
            <div class="flex gap-x-12">
                <a href="{{ route('home') }}" class="text-sm font-semibold leading-6 text-gray-900 hover:text-indigo-600">Home</a>
                <a href="{{ route('packages.index') }}" class="text-sm font-semibold leading-6 text-gray-900 hover:text-indigo-600">Packages</a>
                <a href="#" class="text-sm font-semibold leading-6 text-gray-900 hover:text-indigo-600">About</a>
            </div>
            <div class="flex flex-1 justify-end">
                @auth
                    <a href="{{ route('dashboard') }}" class="text-sm font-semibold leading-6 text-gray-900">Dashboard <span aria-hidden="true">&rarr;</span></a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-semibold leading-6 text-gray-900">Log in <span aria-hidden="true">&rarr;</span></a>
                @endauth
            </div>
        </nav>
    </header>

    <main>
        {{ $slot }}
    </main>

    <footer class="bg-white border-t border-gray-200 mt-24">
        <div class="mx-auto max-w-7xl overflow-hidden px-6 py-20 sm:py-24 lg:px-8">
            <nav class="mb-10 columns-2 sm:flex sm:justify-center sm:space-x-12" aria-label="Footer">
                <div class="pb-6"><a href="{{ route('home') }}" class="text-sm leading-6 text-gray-600 hover:text-gray-900">Home</a></div>
                <div class="pb-6"><a href="{{ route('packages.index') }}" class="text-sm leading-6 text-gray-600 hover:text-gray-900">Tourism Packages</a></div>
                <div class="pb-6"><a href="#" class="text-sm leading-6 text-gray-600 hover:text-gray-900">Homestays</a></div>
                <div class="pb-6"><a href="#" class="text-sm leading-6 text-gray-600 hover:text-gray-900">Contact Us</a></div>
            </nav>
            <p class="mt-10 text-center text-xs leading-5 text-gray-500">&copy; {{ date('Y') }} DesaOS, Inc. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
