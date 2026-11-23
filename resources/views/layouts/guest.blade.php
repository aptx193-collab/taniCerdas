<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'taniCerdas') }}</title>
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-kertas font-sans text-ink antialiased">
        <div class="min-h-screen lg:grid lg:grid-cols-2">
            <aside class="relative hidden overflow-hidden bg-tua p-12 text-white lg:flex lg:flex-col lg:justify-between">
                <div class="pointer-events-none absolute inset-0" style="background-image: repeating-linear-gradient(115deg, rgba(255,255,255,.05) 0 2px, transparent 2px 16px)"></div>
                <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-padi"></div>
                <a href="/" class="relative font-display text-4xl leading-none">tani<span class="italic text-padi">Cerdas</span></a>
                <div class="relative max-w-md">
                    <p class="font-display text-5xl leading-tight">Catat biaya dan panen padi, cukup dengan satu kalimat.</p>
                    <p class="mt-6 text-white/70">Untung bersih tiap musim terhitung otomatis, sesuai status lahanmu: milik sendiri, sewa, atau bagi hasil.</p>
                </div>
                <p class="relative text-sm text-white/60">Pencatatan usaha tani untuk petani padi.</p>
            </aside>

            <main class="flex min-h-screen flex-col justify-center px-6 py-12 sm:px-12 lg:min-h-0">
                <div class="mx-auto w-full max-w-md">
                    <a href="/" class="font-display text-3xl leading-none text-tua lg:hidden">tani<span class="italic text-daun">Cerdas</span></a>
                    {{ $slot }}
                </div>
            </main>
        </div>
    </body>
</html>