<x-app-layout>
    <a href="{{ route('dashboard') }}" class="text-sm font-semibold text-muted hover:text-tua">← Kembali ke Beranda</a>

    <h1 class="mt-3 font-display text-5xl leading-none text-tua">Untuk sawah mana?</h1>
    <p class="mt-2 text-muted">Ada lebih dari satu musim yang sedang berjalan. Pilih tempat biaya ini dicatat.</p>

    <ul class="mt-8 border-t border-garis">
        @foreach ($daftar as $m)
            <li class="border-b border-garis">
                <a href="{{ route('catat.index', ['musim' => $m->id]) }}" class="flex flex-wrap items-center gap-4 py-6 hover:bg-lembut/50">
                    <div class="min-w-0 flex-1">
                        <p class="font-display text-3xl text-tua">{{ $m->label }}</p>
                        <p class="mt-1 text-sm text-muted">{{ $m->jenis_padi }}, tanam {{ $m->tanggal_tanam->translatedFormat('j F Y') }}</p>
                    </div>
                    <span class="rounded-full bg-tua px-4 py-2 text-sm font-bold text-white">Pilih</span>
                </a>
            </li>
        @endforeach
    </ul>

    <p class="mt-6 text-sm text-muted">
        Biaya yang terlupa untuk musim yang sudah selesai dicatat dari halaman
        <a href="{{ route('musim-tanam.index') }}" class="font-bold text-daun hover:text-tua">Musim tanam</a>, lewat tautan Lihat biaya.
    </p>
</x-app-layout>