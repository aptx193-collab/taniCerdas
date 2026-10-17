@php
    $kat = config('kategori_biaya');
    $lahanSewa = $musim->lahan->status === 'sewa';
@endphp

<x-app-layout>
    <a href="{{ route('biaya.index', ['musim' => $musim->id]) }}" class="text-sm font-semibold text-muted hover:text-tua">← Kembali ke Biaya</a>

    <h1 class="mt-3 font-display text-5xl leading-none text-tua">Pilih jenis biaya</h1>
    <p class="mt-2 text-muted">{{ $musim->lahan->nama_lahan }}, {{ $musim->nama }}. Pilih jenis yang mau dicatat.</p>

    @if (session('sukses'))
        <div role="status" class="mt-6 rounded-xl bg-lembut px-4 py-3 text-sm font-semibold text-tua">{{ session('sukses') }}</div>
    @endif

    <div class="mt-8 grid gap-3 sm:grid-cols-2">
        @foreach ($kat as $kode => $meta)
            @if ($kode === 'sewa_lahan' && ! $lahanSewa)
                <div class="flex overflow-hidden rounded-2xl border border-dashed border-garis opacity-60">
                    <span class="w-2 shrink-0" style="background-color: {{ $meta['warna'] }}"></span>
                    <span class="p-4">
                        <span class="block font-bold">{{ $meta['label'] }}</span>
                        <span class="block text-sm text-muted">Hanya untuk lahan berstatus sewa</span>
                    </span>
                </div>
            @else
                <a href="{{ route('biaya.create', ['musim' => $musim->id, 'kategori' => $kode]) }}"
                   class="flex overflow-hidden rounded-2xl border border-garis bg-white hover:border-tua">
                    <span class="w-2 shrink-0" style="background-color: {{ $meta['warna'] }}"></span>
                    <span class="p-4">
                        <span class="block font-bold">{{ $meta['label'] }}</span>
                        <span class="block text-sm text-muted">{{ $meta['contoh'] }}</span>
                    </span>
                </a>
            @endif
        @endforeach
    </div>
</x-app-layout>