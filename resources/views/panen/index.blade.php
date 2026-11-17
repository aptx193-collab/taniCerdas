@php
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $angka = fn ($n) => rtrim(rtrim(number_format($n, 2, ',', '.'), '0'), ',');
@endphp

<x-app-layout>
    <a href="{{ route('dashboard') }}" class="text-sm font-semibold text-muted hover:text-tua">← Kembali ke Beranda</a>

    <div class="mt-3 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="font-display text-5xl leading-none text-tua">Panen</h1>
            <p class="mt-2 text-muted">{{ $musim->label }}</p>
        </div>
        <select onchange="location = this.value" aria-label="Pilih musim tanam"
                class="rounded-xl border-garis bg-white px-4 py-2 text-sm font-semibold focus:border-tua focus:ring-tua">
            @foreach ($musimList as $m)
                <option value="{{ route('panen.index', ['musim' => $m->id]) }}" @selected($m->id === $musim->id)>
                    {{ $m->label }}
                </option>
            @endforeach
        </select>
    </div>

    @if (session('sukses'))
        <div role="status" class="mt-6 rounded-xl bg-lembut px-4 py-3 text-sm font-semibold text-tua">{{ session('sukses') }}</div>
    @endif

    <section class="mt-8 rounded-3xl bg-tua p-6 text-white lg:p-8">
        <div class="grid gap-6 sm:grid-cols-2">
            <div>
                <p class="text-sm font-semibold text-white/70">Total panen</p>
                <p class="mt-1 font-display text-6xl leading-none">{{ $angka($ringkasan['total_berat_kg']) }} kg</p>
                <p class="mt-2 text-white/70">{{ $jumlahKarung }} karung</p>
            </div>
            <div>
                <p class="text-sm font-semibold text-white/70">{{ $ringkasan['bagian_pemilik'] > 0 ? 'Pendapatan petani' : 'Pendapatan' }}</p>
                <p class="mt-1 font-display text-5xl leading-none">{{ $rp($ringkasan['pendapatan_petani']) }}</p>
                @if ($ringkasan['bagian_pemilik'] > 0)
                    <p class="mt-2 text-white/70">Kotor {{ $rp($ringkasan['pendapatan_kotor']) }}, bagian pemilik lahan {{ $rp($ringkasan['bagian_pemilik']) }}</p>
                @endif
            </div>
        </div>
    </section>

    @if ($musim->status === 'berjalan' && $daftar->isNotEmpty())
    <div class="mt-6 flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-padi bg-white p-4">
        <p class="max-w-md text-sm text-tua">Panen sudah selesai? Tandai musim ini selesai supaya kamu bisa memulai musim berikutnya di lahan ini.</p>
        <form method="POST" action="{{ route('musim-tanam.selesai', $musim) }}" onsubmit="return confirm(@js('Tandai '.$musim->label.' selesai?'))">
            @csrf
            <button type="submit" class="rounded-full bg-tua px-5 py-2 text-sm font-bold text-white hover:bg-daun">Selesaikan musim</button>
        </form>
    </div>
    @endif

    @if ($daftar->isEmpty())
        <div class="mt-8 rounded-xl border border-padi bg-white px-4 py-3 text-sm text-tua">
            Panen boleh dicatat bertahap. Tiap catatan punya tanggal sendiri, dan semuanya dijumlahkan.
        </div>
    @endif

    <ul class="mt-6 border-t border-garis">
        @forelse ($daftar as $p)
            <li class="flex flex-wrap items-center gap-4 border-b border-garis py-5">
                <div class="min-w-0 flex-1">
                    <p class="font-display text-3xl text-tua">{{ $p->tanggal_panen->translatedFormat('j F Y') }}</p>
                    <p class="mt-1 text-sm text-muted">
                        {{ $p->detail_count }} karung, {{ $angka($p->detail_sum_berat_kg) }} kg, {{ $rp($p->harga_per_kg) }} per kg
                    </p>
                </div>
                <p class="font-display text-2xl text-daun">{{ $rp(round($p->detail_sum_berat_kg * $p->harga_per_kg)) }}</p>
                <a href="{{ route('panen.edit', $p) }}" class="text-sm font-bold text-daun hover:text-tua">Ubah</a>
                <form method="POST" action="{{ route('panen.destroy', $p) }}" onsubmit="return confirm('Hapus catatan panen ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-sm font-bold text-cabai hover:underline">Hapus</button>
                </form>
            </li>
        @empty
            <li class="py-16 text-center">
                <p class="font-display text-4xl text-tua">Belum ada panen</p>
                <p class="mt-2 text-muted">Catat panen pertama musim ini.</p>
            </li>
        @endforelse
    </ul>

    <div class="mt-8">
        <a href="{{ route('panen.create', ['musim' => $musim->id]) }}" class="rounded-full bg-tua px-6 py-3 font-bold text-white hover:bg-daun">+ Catat panen</a>
    </div>
</x-app-layout>