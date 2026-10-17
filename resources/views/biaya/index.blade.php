@php
    $kat = config('kategori_biaya');
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $angka = fn ($n) => rtrim(rtrim(number_format($n, 2, ',', '.'), '0'), ',');
@endphp

<x-app-layout>
    <a href="{{ route('musim-tanam.index') }}" class="text-sm font-semibold text-muted hover:text-tua">← Kembali ke Musim tanam</a>

    <div class="mt-3 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="font-display text-5xl leading-none text-tua">Biaya perawatan</h1>
            <p class="mt-2 text-muted">{{ $musim->lahan->nama_lahan }}, {{ $musim->nama }} {{ $musim->tanggal_tanam->format('Y') }}</p>
        </div>
        <select onchange="location = this.value" aria-label="Pilih musim tanam"
                class="rounded-xl border-garis bg-white px-4 py-2 text-sm font-semibold focus:border-tua focus:ring-tua">
            @foreach ($musimList as $m)
                <option value="{{ route('biaya.index', ['musim' => $m->id]) }}" @selected($m->id === $musim->id)>
                    {{ $m->lahan->nama_lahan }}, {{ $m->nama }} {{ $m->tanggal_tanam->format('Y') }}
                </option>
            @endforeach
        </select>
    </div>

    @if (session('sukses'))
        <div role="status" class="mt-6 rounded-xl bg-lembut px-4 py-3 text-sm font-semibold text-tua">{{ session('sukses') }}</div>
    @endif

    <section class="mt-8 rounded-3xl bg-tua p-6 text-white lg:p-8">
        <p class="text-sm font-semibold text-white/70">Total biaya musim ini</p>
        <p class="mt-1 font-display text-6xl leading-none">{{ $rp($totalMusim) }}</p>
        <p class="mt-2 text-white/70">{{ $jumlahCatatan }} catatan</p>
    </section>

    <div class="mt-6 flex gap-2 overflow-x-auto pb-1">
        <a href="{{ route('biaya.index', ['musim' => $musim->id]) }}"
           class="shrink-0 rounded-full border px-4 py-2 text-sm font-bold {{ $kategori ? 'border-garis bg-white text-ink' : 'border-tua bg-tua text-white' }}">Semua</a>
        @foreach ($kat as $kode => $meta)
            <a href="{{ route('biaya.index', ['musim' => $musim->id, 'kategori' => $kode]) }}"
               class="shrink-0 rounded-full border px-4 py-2 text-sm font-bold {{ $kategori === $kode ? 'border-tua bg-tua text-white' : 'border-garis bg-white text-ink' }}">{{ $meta['label'] }}</a>
        @endforeach
    </div>

    <ul class="mt-6 border-t border-garis">
        @forelse ($biaya as $b)
            @php
                $detail = match (true) {
                    $b->kategori === 'tenaga_kerja' && $b->jumlah_orang => $b->jumlah_orang . ' orang × ' . $b->hari_kerja . ' hari × ' . $rp($b->harga_satuan),
                    $b->satuan && $b->satuan !== 'borongan' && $b->harga_satuan => $angka($b->jumlah) . ' ' . $b->satuan . ' × ' . $rp($b->harga_satuan),
                    $b->satuan === 'borongan' => 'Borongan',
                    default => '',
                };
            @endphp
            <li class="flex flex-wrap items-center gap-4 border-b border-garis py-5">
                <span class="h-3 w-3 shrink-0 rounded-full" style="background-color: {{ $kat[$b->kategori]['warna'] }}"></span>
                <div class="min-w-0 flex-1">
                    <p class="font-bold">
                        {{ $b->item }}
                        @if ($b->sumber_input === 'otomatis')
                            <span class="ml-1 rounded-full bg-lembut px-2 py-0.5 text-xs font-bold text-tua">Otomatis</span>
                        @endif
                    </p>
                    <p class="text-sm text-muted">
                        {{ $kat[$b->kategori]['label'] }}@if ($detail), {{ $detail }}@endif · {{ $b->tanggal->translatedFormat('j M Y') }}
                    </p>
                    @if ($b->keterangan)
                        <p class="text-sm text-muted">{{ $b->keterangan }}</p>
                    @endif
                </div>
                <p class="font-display text-2xl text-tua">{{ $rp($b->biaya) }}</p>
                <a href="{{ route('biaya.edit', $b) }}" class="text-sm font-bold text-daun hover:text-tua">Ubah</a>
                @can('delete', $b)
                    <form method="POST" action="{{ route('biaya.destroy', $b) }}" onsubmit="return confirm('Hapus catatan biaya ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-sm font-bold text-cabai hover:underline">Hapus</button>
                    </form>
                @endcan
            </li>
        @empty
            <li class="py-16 text-center">
                <p class="font-display text-4xl text-tua">Belum ada biaya</p>
                <p class="mt-2 text-muted">Catat biaya pertama musim ini.</p>
            </li>
        @endforelse
    </ul>

    <div class="mt-8 flex flex-wrap gap-3">
        <a href="{{ route('biaya.pilih', ['musim' => $musim->id]) }}" class="rounded-full bg-tua px-6 py-3 font-bold text-white hover:bg-daun">+ Isi manual</a>
        <span class="rounded-full border border-garis px-6 py-3 font-bold text-muted">Catat dengan kalimat (segera)</span>
    </div>
</x-app-layout>