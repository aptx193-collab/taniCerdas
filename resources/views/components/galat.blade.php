@props(['kode', 'judul'])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $judul }} · taniCerdas</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="bg-kertas font-sans text-ink antialiased">
    <main class="relative flex min-h-screen items-center justify-center overflow-hidden px-6">
        <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-padi"></div>
        <div class="relative max-w-lg text-center">
            <a href="/" class="font-display text-3xl leading-none text-tua">tani<span class="italic text-daun">Cerdas</span></a>
            <p class="mt-10 font-display text-9xl leading-none text-tua">{{ $kode }}</p>
            <h1 class="mt-4 font-display text-4xl text-tua">{{ $judul }}</h1>
            <p class="mt-3 text-muted">{{ $slot }}</p>
            <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
                <a href="{{ url('/') }}" class="rounded-full bg-tua px-8 py-3 font-bold text-white hover:bg-daun">Ke beranda</a>
                <a href="javascript:history.back()" class="font-bold text-tua hover:text-daun">Kembali</a>
            </div>
        </div>
    </main>
</body>
</html>