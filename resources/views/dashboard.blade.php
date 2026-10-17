@php
    $kategori = [
        ['Benih', 'bg-terong'], ['Pupuk', 'bg-daun-muda'], ['Obat dan pestisida', 'bg-cabai'], ['Tenaga kerja', 'bg-padi'],
        ['Alat, mesin, BBM', 'bg-alat'], ['Pengairan', 'bg-air'], ['Sewa lahan', 'bg-langit-muda'], ['Lainnya', 'bg-muted'],
    ];
@endphp

<x-app-layout>
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="font-display text-2xl italic text-muted">Selamat datang,</p>
            <h1 class="font-display text-5xl leading-none text-tua lg:text-6xl">{{ Auth::user()->name }}</h1>
        </div>
        <span class="rounded-full border border-garis px-4 py-2 text-sm font-semibold text-muted">Belum ada musim tanam</span>
    </div>

    <section class="relative mt-8 overflow-hidden rounded-3xl bg-tua p-7 text-white lg:p-10">
        <div class="pointer-events-none absolute inset-0" style="background-image: repeating-linear-gradient(115deg, rgba(255,255,255,.05) 0 2px, transparent 2px 16px)"></div>
        <div class="pointer-events-none absolute -right-20 -top-20 h-60 w-60 rounded-full bg-padi"></div>
        <div class="relative">
            <p class="text-sm font-semibold text-white/70">Untung bersih musim ini</p>
            <p class="mt-2 font-display text-7xl leading-none lg:text-8xl">Rp&nbsp;0</p>
            <p class="mt-4 max-w-sm text-white/70">Catat biaya dan panen pertama Anda. Angka ini terhitung otomatis.</p>
            <a href="#" class="mt-7 inline-flex items-center gap-2 rounded-full bg-padi px-6 py-3 font-bold text-tua hover:brightness-105">
                Catat dengan kalimat <span aria-hidden="true">→</span>
            </a>
        </div>
    </section>

    <dl class="mt-8 grid grid-cols-1 divide-y divide-garis border-y border-garis lg:grid-cols-3 lg:divide-x lg:divide-y-0">
        <div class="py-6 lg:px-8 lg:first:pl-0">
            <dt class="text-sm font-semibold text-muted">Pendapatan</dt>
            <dd class="mt-1 font-display text-5xl text-daun">Rp 0</dd>
            <p class="mt-1 text-sm text-muted">Dari catatan panen</p>
        </div>
        <div class="py-6 lg:px-8">
            <dt class="text-sm font-semibold text-muted">Total biaya</dt>
            <dd class="mt-1 font-display text-5xl text-langit">Rp 0</dd>
            <p class="mt-1 text-sm text-muted">Dari catatan perawatan</p>
        </div>
        <div class="py-6 lg:px-8">
            <dt class="text-sm font-semibold text-muted">Biaya per kg gabah</dt>
            <dd class="mt-1 font-display text-5xl text-tua">Rp 0</dd>
            <p class="mt-1 text-sm text-muted">Terisi setelah panen dicatat</p>
        </div>
    </dl>

    <div class="mt-12 grid gap-12 lg:grid-cols-5">
        <section class="lg:col-span-3">
            <h2 class="font-display text-3xl text-tua">Mulai dari sini</h2>
            <ol class="mt-4">
                <li class="flex items-start gap-5 border-t border-garis py-5">
                    <span class="w-8 font-display text-4xl leading-none text-daun">1</span>
                    <div class="flex-1">
                        <p class="font-bold">Tambah lahan</p>
                        <p class="text-sm text-muted">Catat lahan dan statusnya: milik sendiri, sewa, atau bagi hasil.</p>
                    </div>
                    <a href="{{ route('lahan.index') }}" class="rounded-full bg-tua px-4 py-2 text-sm font-bold text-white hover:bg-daun">Mulai</a>
                </li>
                <li class="flex items-start gap-5 border-t border-garis py-5">
                    <span class="w-8 font-display text-4xl leading-none text-daun">2</span>
                    <div class="flex-1">
                        <p class="font-bold">Buat musim tanam</p>
                        <p class="text-sm text-muted">Tentukan jenis padi dan tanggal tanam.</p>
                    </div>
                    <a href="{{ route('musim-tanam.create') }}" class="rounded-full bg-tua px-4 py-2 text-sm font-bold text-white hover:bg-daun">Mulai</a>
                </li>
                <li class="flex items-start gap-5 border-y border-garis py-5 opacity-60">
                    <span class="w-8 font-display text-4xl leading-none text-daun">3</span>
                    <div class="flex-1">
                        <p class="font-bold">Catat biaya pertama</p>
                        <p class="text-sm text-muted">Tulis satu kalimat, AI yang merapikan.</p>
                    </div>
                </li>
            </ol>
        </section>

        <section class="lg:col-span-2">
            <h2 class="font-display text-3xl text-tua">Ke mana uang keluar</h2>
            <div class="mt-4 h-3 rounded-full bg-lembut"></div>
            <ul class="mt-4 divide-y divide-garis text-sm">
                @foreach ($kategori as [$nama, $warna])
                    <li class="flex items-center gap-3 py-2.5">
                        <span class="h-2.5 w-2.5 rounded-full {{ $warna }}"></span>
                        <span class="flex-1">{{ $nama }}</span>
                        <span class="font-semibold text-muted">Rp 0</span>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>
</x-app-layout>