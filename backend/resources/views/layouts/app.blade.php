<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name', 'Classifieds') }} — App</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    <div class="flex min-h-screen">
        <aside class="hidden w-64 shrink-0 border-r border-slate-200 bg-white lg:block">
            <div class="flex h-16 items-center border-b border-slate-200 px-6">
                <a href="{{ route('app.dashboard') }}" class="text-lg font-semibold text-indigo-600">Classifieds</a>
            </div>
            <nav class="space-y-1 p-4">
                @auth
                    <x-nav-link href="{{ route('app.dashboard') }}" :active="request()->routeIs('app.dashboard')">Dashboard</x-nav-link>
                    <x-nav-link href="{{ route('app.post-ad') }}" :active="request()->routeIs('app.post-ad')">Post Ad</x-nav-link>
                    <x-nav-link href="{{ route('app.my-listings') }}" :active="request()->routeIs('app.my-listings')">My Listings</x-nav-link>
                    <x-nav-link href="{{ route('app.favorites') }}" :active="request()->routeIs('app.favorites')">Favorites</x-nav-link>
                    <x-nav-link href="{{ route('app.messages') }}" :active="request()->routeIs('app.messages')">Messages</x-nav-link>
                    <x-nav-link href="{{ route('app.saved-searches') }}" :active="request()->routeIs('app.saved-searches')">Saved Searches</x-nav-link>
                    <x-nav-link href="{{ route('app.vendor') }}" :active="request()->routeIs('app.vendor')">Vendor</x-nav-link>
                @else
                    <x-nav-link href="{{ route('app.login') }}" :active="request()->routeIs('app.login')">Sign in</x-nav-link>
                    <x-nav-link href="{{ route('app.register') }}" :active="request()->routeIs('app.register')">Register</x-nav-link>
                @endauth
            </nav>
            @auth
                <div class="absolute bottom-0 w-64 border-t border-slate-200 p-4">
                    <p class="truncate text-sm font-medium">{{ auth()->user()->name }}</p>
                    <form method="POST" action="{{ route('logout') }}" class="mt-2">
                        @csrf
                        <button type="submit" class="text-sm text-slate-500 hover:text-slate-700">Sign out</button>
                    </form>
                </div>
            @endauth
        </aside>

        <div class="flex flex-1 flex-col">
            <header class="flex h-16 items-center justify-between border-b border-slate-200 bg-white px-4 lg:px-8">
                <h1 class="text-lg font-semibold">{{ $header ?? 'App' }}</h1>
                <div class="flex items-center gap-3 lg:hidden">
                    <a href="{{ route('app.dashboard') }}" class="text-sm text-indigo-600">Menu</a>
                </div>
            </header>

            <main class="flex-1 p-4 lg:p-8">
                @if (session('success'))
                    <x-alert type="success" class="mb-6">{{ session('success') }}</x-alert>
                @endif
                @if (session('error'))
                    <x-alert type="error" class="mb-6">{{ session('error') }}</x-alert>
                @endif
                {{ $slot }}
            </main>
        </div>
    </div>
    @livewireScripts
</body>
</html>
