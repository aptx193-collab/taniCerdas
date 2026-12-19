<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'taniCerdas') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700|young-serif:400&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-embun font-sans text-ink antialiased">
        <x-sidebar />

        <div class="lg:pl-64 print:pl-0">
            <header class="flex items-center justify-between bg-tua px-5 py-4 text-white lg:hidden print:hidden">
                <div class="flex items-center gap-2">
                    <a href="{{ route('dashboard') }}" class="font-display text-2xl leading-none">tani<span class="italic text-padi">Cerdas</span></a>
                    @if (auth()->user()->adalahAdmin())
                        <span class="rounded-full bg-padi px-2 py-0.5 text-xs font-bold text-tua">Admin</span>
                    @endif
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-full bg-white/15 px-3 py-1.5 text-sm font-semibold hover:bg-white/25">Keluar</button>
                </form>
            </header>

            @isset($header)
                <div class="mx-auto max-w-lg px-5 pt-5 md:max-w-3xl lg:max-w-5xl lg:px-10 lg:pt-8">{{ $header }}</div>
            @endisset
            @if (session('info'))
                <div class="mx-auto max-w-lg px-5 pt-6 md:max-w-3xl lg:max-w-5xl lg:px-12 lg:pt-10">
                    <div role="status" class="rounded-xl border border-padi bg-white px-4 py-3 text-sm font-semibold text-tua">{{ session('info') }}</div>
                </div>
            @endif
            <main class="mx-auto w-full max-w-lg px-5 pb-28 pt-4 md:max-w-3xl lg:max-w-5xl lg:px-10 lg:pb-12 lg:pt-10">
                {{ $slot }}
            </main>
        </div>

        <x-bottom-nav />
    </body>
</html>