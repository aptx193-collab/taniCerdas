<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>taniCerdas · Catat usaha tani padi dengan satu kalimat</title>
    <meta name="description" content="Aplikasi pencatatan biaya dan hasil panen padi. Tulis satu kalimat, AI merapikannya, untung bersih terhitung otomatis.">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-kertas font-sans text-ink antialiased">
    <header class="mx-auto flex max-w-6xl items-center justify-between px-6 py-6">
        <a href="/" class="font-display text-3xl leading-none text-tua">tani<span class="italic text-daun">Cerdas</span></a>
        <nav class="flex items-center gap-3">
            @auth
                <a href="{{ route('dashboard') }}" class="rounded-full bg-tua px-5 py-2.5 font-bold text-white hover:bg-daun">Buka Beranda</a>
            @else
                <a href="{{ route('login') }}" class="px-3 py-2 font-bold text-tua hover:text-daun">Masuk</a>
                <a href="{{ route('register') }}" class="rounded-full bg-tua px-5 py-2.5 font-bold text-white hover:bg-daun">Daftar</a>
            @endauth
        </nav>
    </header>

    <main>
        <section class="mx-auto grid max-w-6xl items-center gap-12 px-6 pb-20 pt-10 lg:grid-cols-2 lg:pt-16">
            <div>
                <h1 class="font-display text-6xl leading-none text-tua lg:text-7xl">Catat usaha tani padi, <span class="italic text-daun">cukup dengan satu kalimat.</span></h1>
                <p class="mt-6 max-w-lg text-lg text-muted">taniCerdas membantu petani mencatat biaya dan hasil panen, lalu menghitung untung bersih tiap musim secara otomatis.</p>
                <div class="mt-8 flex flex-wrap items-center gap-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-full bg-padi px-8 py-3.5 font-bold text-tua hover:brightness-105">Buka Beranda</a>
                    @else
                        <a href="{{ route('register') }}" class="rounded-full bg-padi px-8 py-3.5 font-bold text-tua hover:brightness-105">Mulai mencatat</a>
                        <a href="{{ route('login') }}" class="font-bold text-tua hover:text-daun">Sudah punya akun? Masuk</a>
                    @endauth
                </div>
            </div>

            <div class="relative overflow-hidden rounded-3xl bg-tua p-7 text-white lg:p-9">
                <div class="pointer-events-none absolute inset-0" style="background-image: repeating-linear-gradient(115deg, rgba(255,255,255,.05) 0 2px, transparent 2px 16px)"></div>
                <div class="pointer-events-none absolute -right-16 -top-16 h-48 w-48 rounded-full bg-padi"></div>
                <div class="relative">
                    <p class="text-sm font-semibold text-white/70">Kamu menulis</p>
                    <p class="mt-2 rounded-2xl bg-white/10 px-4 py-3">tadi beli urea 5 karung 450rb, upah tanam 6 orang 600rb</p>
                    <p class="mt-6 text-sm font-semibold text-white/70">AI merapikan, kamu memeriksa, lalu menyimpan</p>
                    <ul class="mt-2 divide-y divide-white/15">
                        <li class="flex items-center gap-3 py-3">
                            <span class="h-3 w-3 rounded-full bg-daun-muda"></span>
                            <span class="flex-1"><span class="block font-bold">Urea</span><span class="text-sm text-white/70">Pupuk, 5 karung</span></span>
                            <span class="font-display text-2xl">Rp 450.000</span>
                        </li>
                        <li class="flex items-center gap-3 py-3">
                            <span class="h-3 w-3 rounded-full bg-padi"></span>
                            <span class="flex-1"><span class="block font-bold">Upah tanam</span><span class="text-sm text-white/70">Tenaga kerja, 6 orang</span></span>
                            <span class="font-display text-2xl">Rp 600.000</span>
                        </li>
                    </ul>
                    <p class="mt-3 flex items-center justify-between border-t border-white/15 pt-4"><span class="font-bold">Total</span><span class="font-display text-3xl">Rp 1.050.000</span></p>
                </div>
            </div>
        </section>

        <section class="border-y border-garis bg-white">
            <div class="mx-auto max-w-6xl px-6 py-16">
                <h2 class="font-display text-4xl text-tua">Cara kerjanya</h2>
                <ol class="mt-8 grid gap-10 md:grid-cols-3">
                    @foreach ([
                        ['Siapkan lahan dan musim', 'Catat lahanmu beserta statusnya, lalu mulai musim tanam. Biaya sewa lahan tercatat otomatis.'],
                        ['Catat biaya dan panen', 'Tulis satu kalimat atau isi form per jenis biaya. Panen dicatat per karung dan boleh bertahap.'],
                        ['Lihat untung bersih', 'Pendapatan, biaya, dan untung bersih terhitung otomatis untuk setiap musim.'],
                    ] as $i => [$judul, $isi])
                        <li>
                            <span class="font-display text-6xl leading-none text-daun">{{ $i + 1 }}</span>
                            <p class="mt-3 text-xl font-bold">{{ $judul }}</p>
                            <p class="mt-2 text-muted">{{ $isi }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>

        <section class="mx-auto max-w-6xl px-6 py-16">
            <h2 class="font-display text-4xl text-tua">Dibuat sesuai kenyataan di sawah</h2>
            <dl class="mt-8 grid gap-x-12 md:grid-cols-2">
                @foreach ([
                    ['Tiga status lahan', 'Milik sendiri, sewa, dan bagi hasil dihitung berbeda, sehingga untungnya sesuai.'],
                    ['Delapan jenis biaya', 'Benih, pupuk, obat, tenaga kerja, alat dan mesin, pengairan, sewa lahan, dan lainnya.'],
                    ['Selalu bisa manual', 'Kalau internet atau AI bermasalah, semua biaya tetap bisa diisi lewat form.'],
                    ['Datamu terpisah', 'Setiap akun hanya melihat lahan, musim, biaya, dan panennya sendiri.'],
                ] as [$judul, $isi])
                    <div class="border-t border-garis py-6">
                        <dt class="font-bold">{{ $judul }}</dt>
                        <dd class="mt-1 text-muted">{{ $isi }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>
    </main>

    <footer class="border-t border-garis">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-6 py-8 text-sm text-muted">
            <span class="font-display text-2xl text-tua">tani<span class="italic text-daun">Cerdas</span></span>
            <span>Proyek mata kuliah Pemrograman Framework, S1 Informatika, Universitas Pancasakti Tegal</span>
        </div>
    </footer>
</body>
</html>