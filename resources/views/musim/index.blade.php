<x-app-layout>
    <a href="{{ route('dashboard') }}" class="text-sm font-semibold text-muted hover:text-tua">← Kembali ke Beranda</a>

    <div class="mt-3 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="font-display text-5xl leading-none text-tua">Musim tanam</h1>
            <p class="mt-2 text-muted">Satu musim mewakili satu kali tanam sampai panen.</p>
        </div>
        <a href="{{ route('musim-tanam.create') }}" class="rounded-full bg-tua px-6 py-3 font-bold text-white hover:bg-daun">+ Tambah musim tanam</a>
    </div>

    @if (session('sukses'))
        <div role="status" class="mt-6 rounded-xl bg-lembut px-4 py-3 text-sm font-semibold text-tua">{{ session('sukses') }}</div>
    @endif

    <ul class="mt-8 border-t border-garis">
        @forelse ($daftar as $musim)
            <li class="flex flex-wrap items-center gap-4 border-b border-garis py-6">
                <div class="min-w-0 flex-1">
                    <p class="font-display text-3xl text-tua">{{ $musim->nama }} <span class="text-muted">{{ $musim->tanggal_tanam->format('Y') }}</span></p>
                    <p class="mt-1 text-sm text-muted">
                        {{ $musim->lahan->nama_lahan }} · {{ $musim->jenis_padi }} · tanam {{ $musim->tanggal_tanam->translatedFormat('j F Y') }}
                    </p>
                    <p class="mt-1 text-sm font-semibold text-tua">
                        Total biaya Rp {{ number_format($musim->biaya_perawatan_sum_biaya ?? 0, 0, ',', '.') }}
                    </p>
                </div>
                <span class="rounded-full px-3 py-1 text-xs font-bold {{ $musim->status === 'berjalan' ? 'bg-daun text-white' : 'bg-lembut text-tua' }}">
                    {{ $musim->status === 'berjalan' ? 'Berjalan' : 'Selesai' }}
                </span>
                <a href="{{ route('biaya.index', ['musim' => $musim->id]) }}" class="text-sm font-bold text-daun hover:text-tua">Lihat biaya</a>
                <a href="{{ route('musim-tanam.edit', $musim) }}" class="text-sm font-bold text-daun hover:text-tua">Ubah</a>
                <form method="POST" action="{{ route('musim-tanam.destroy', $musim) }}" onsubmit="return confirm('Hapus musim tanam ini beserta semua biayanya?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-sm font-bold text-cabai hover:underline">Hapus</button>
                </form>
            </li>
        @empty
            <li class="py-16 text-center">
                <p class="font-display text-4xl text-tua">Belum ada musim tanam</p>
                <p class="mt-2 text-muted">Buat musim tanam pertama untuk mulai mencatat biaya dan panen.</p>
                <a href="{{ route('musim-tanam.create') }}" class="mt-6 inline-block rounded-full bg-tua px-6 py-3 font-bold text-white hover:bg-daun">+ Tambah musim tanam</a>
            </li>
        @endforelse
    </ul>
</x-app-layout>