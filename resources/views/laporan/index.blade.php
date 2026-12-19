@php
    $kat = config('kategori_biaya');
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $angka = fn ($n) => rtrim(rtrim(number_format($n, 2, ',', '.'), '0'), ',');
    $cetakWarna = 'print-color-adjust: exact; -webkit-print-color-adjust: exact';

    $r = $ringkasan;
    $berjalan = $musim->status === 'berjalan';
    $sudahPanen = $r['sudah_panen'];
    $totalBiaya = $r['total_biaya'];
    $statusLahan = $musim->lahan->status;
    $persenBagi = (int) $musim->lahan->persen_bagi_hasil;
    $untung = $r['untung_bersih'];
    $rataHarga = $sudahPanen ? (int) round($r['pendapatan_kotor'] / $r['total_berat_kg']) : null;

    $urut = collect($kat)
        ->map(fn ($meta, $kode) => ['meta' => $meta, 'nilai' => (int) ($r['per_kategori'][$kode] ?? 0)])
        ->sortByDesc('nilai')
        ->values();
    $terbesar = $urut->first();

    if ($sudahPanen) {
        $teks = collect([
            $r['margin_persen'] !== null ? 'Margin ' . $r['margin_persen'] . '%' : null,
            $r['biaya_per_kg'] !== null ? 'biaya ' . $rp($r['biaya_per_kg']) . ' per kg gabah' : null,
        ])->filter()->implode(', ');
        $hero = ['label' => $berjalan ? 'Untung bersih sementara' : 'Untung bersih', 'judul' => ($untung < 0 ? '-' : '') . $rp(abs($untung)), 'teks' => $teks];
    } else {
        $hero = ['label' => 'Biaya musim ini sejauh ini', 'judul' => $rp($totalBiaya), 'teks' => 'Belum ada catatan panen, jadi untung bersih belum bisa dihitung.'];
    }

    $catatanLahan = match ($statusLahan) {
        'sewa' => 'Lahan sewa: biaya sewa ' . $rp($r['per_kategori']['sewa_lahan'] ?? 0) . ' sudah termasuk dalam total biaya.',
        'bagi_hasil' => 'Lahan bagi hasil: bagian pemilik lahan ' . $persenBagi . '% dipotong dari pendapatan.',
        default => 'Lahan milik sendiri: tidak ada biaya sewa dan tidak ada bagian pemilik lahan.',
    };
@endphp

<x-app-layout>
    {{-- Kop khusus cetak --}}
    <div class="mb-6 hidden border-b border-garis pb-4 print:block">
        <p class="font-display text-3xl text-tua">taniCerdas</p>
        <p class="text-sm text-muted">Laporan usaha tani · dicetak {{ now()->translatedFormat('j F Y, H:i') }} oleh {{ Auth::user()->name }}</p>
    </div>

    <div class="print:hidden">
        <a href="{{ route('dashboard', ['musim' => $musim->id]) }}" class="text-sm font-semibold text-muted hover:text-tua">← Kembali ke Beranda</a>
    </div>

    <div class="mt-3 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="font-display text-5xl leading-none text-tua">Laporan</h1>
            <p class="mt-2 text-muted">{{ $musim->label }} ({{ $berjalan ? 'berjalan' : 'selesai' }}) · {{ $musim->jenis_padi }}</p>
        </div>
        <div class="flex flex-wrap items-center gap-3 print:hidden">
            <select onchange="location = this.value" aria-label="Pilih musim tanam"
                    class="rounded-full border-garis bg-white px-4 py-2 text-sm font-semibold text-muted focus:border-tua focus:ring-tua">
                @foreach ($musimList as $m)
                    <option value="{{ route('laporan.index', ['musim' => $m->id]) }}" @selected($m->id === $musim->id)>
                        {{ $m->label }} ({{ $m->status === 'berjalan' ? 'berjalan' : 'selesai' }})
                    </option>
                @endforeach
            </select>
            <button type="button" onclick="window.print()" class="rounded-full border border-tua px-5 py-2 text-sm font-bold text-tua hover:bg-tua hover:text-white">
                Cetak laporan
            </button>
        </div>
    </div>

    <section class="relative mt-8 overflow-hidden rounded-3xl bg-tua p-7 text-white lg:p-10" style="{{ $cetakWarna }}">
        <div class="pointer-events-none absolute -right-20 -top-20 h-60 w-60 rounded-full bg-padi" style="{{ $cetakWarna }}"></div>
        <div class="relative">
            <p class="text-sm font-semibold text-white/80">{{ $hero['label'] }}</p>
            <p class="mt-2 font-display text-6xl leading-none lg:text-7xl">{{ $hero['judul'] }}</p>
            @if ($hero['teks'])
                <p class="mt-4 max-w-md text-white/80">{{ $hero['teks'] }}</p>
            @endif
            @if ($sudahPanen && $berjalan)
                <p class="mt-2 max-w-md text-sm text-white/70">Musim masih berjalan, jadi angka ini bisa berubah kalau masih ada biaya atau panen yang dicatat.</p>
            @endif
        </div>
    </section>

    <div class="mt-12 grid gap-12 lg:grid-cols-2">
        <section>
            <h2 class="font-display text-3xl text-tua">Pendapatan</h2>
            <dl class="mt-4 divide-y divide-garis border-y border-garis">
                <div class="flex items-center justify-between py-3">
                    <dt class="text-muted">Total panen</dt>
                    <dd class="font-semibold">{{ $sudahPanen ? $angka($r['total_berat_kg']) . ' kg' : '-' }}</dd>
                </div>
                <div class="flex items-center justify-between py-3">
                    <dt class="text-muted">Harga rata-rata</dt>
                    <dd class="font-semibold">{{ $rataHarga ? $rp($rataHarga) . ' per kg' : '-' }}</dd>
                </div>
                <div class="flex items-center justify-between py-3">
                    <dt class="text-muted">Pendapatan kotor</dt>
                    <dd class="font-semibold">{{ $rp($r['pendapatan_kotor']) }}</dd>
                </div>
                <div class="flex items-center justify-between py-3">
                    <dt class="text-muted">Bagian pemilik lahan{{ $statusLahan === 'bagi_hasil' ? ' (' . $persenBagi . '%)' : '' }}</dt>
                    <dd class="font-semibold">{{ $rp($r['bagian_pemilik']) }}</dd>
                </div>
                <div class="flex items-center justify-between py-3">
                    <dt class="font-bold">Pendapatan petani</dt>
                    <dd class="font-display text-2xl text-daun">{{ $rp($r['pendapatan_petani']) }}</dd>
                </div>
            </dl>
            <p class="mt-3 text-sm text-muted">{{ $catatanLahan }}</p>
            <p class="mt-2 text-sm text-muted">{{ $jumlahPanen }} catatan panen</p>
        </section>

        <section>
            <h2 class="font-display text-3xl text-tua">Biaya per kategori</h2>
            <ul class="mt-4 divide-y divide-garis border-y border-garis">
                @foreach ($urut as $baris)
                    @php
                        $nilai = $baris['nilai'];
                        $persen = $nilai > 0 && $totalBiaya > 0 ? max(1, (int) round($nilai / $totalBiaya * 100)) : 0;
                    @endphp
                    <li class="py-3">
                        <div class="flex items-center gap-3">
                            <span class="h-2.5 w-2.5 shrink-0 rounded-full" style="background-color: {{ $baris['meta']['warna'] }}; {{ $cetakWarna }}"></span>
                            <span class="flex-1 {{ $nilai > 0 ? '' : 'text-muted' }}">{{ $baris['meta']['label'] }}</span>
                            <span class="w-10 text-right text-sm text-muted">{{ $persen }}%</span>
                            <span class="w-32 text-right font-semibold {{ $nilai > 0 ? '' : 'text-muted' }}">{{ $rp($nilai) }}</span>
                        </div>
                        <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-lembut" style="{{ $cetakWarna }}">
                            <div class="h-full rounded-full" style="width: {{ $persen }}%; background-color: {{ $baris['meta']['warna'] }}; {{ $cetakWarna }}"></div>
                        </div>
                    </li>
                @endforeach
                <li class="flex items-center justify-between py-3">
                    <span class="font-bold">Total biaya</span>
                    <span class="font-display text-2xl text-langit">{{ $rp($totalBiaya) }}</span>
                </li>
            </ul>
            <p class="mt-3 text-sm text-muted">
                {{ $jumlahCatatan }} catatan biaya.
                @if ($terbesar && $terbesar['nilai'] > 0)
                    Terbesar: {{ $terbesar['meta']['label'] }}, {{ max(1, (int) round($terbesar['nilai'] / $totalBiaya * 100)) }}% dari total biaya.
                @endif
            </p>
        </section>
    </div>

    <section class="mt-12 rounded-2xl border border-padi bg-white p-5" style="{{ $cetakWarna }}">
        <p class="text-sm font-semibold text-muted">Cara menghitung</p>
        <p class="mt-1 text-tua">Untung bersih = pendapatan petani − total biaya. Margin = untung bersih ÷ pendapatan petani. Biaya per kg = total biaya ÷ total kg panen.</p>
    </section>

    <div class="mt-8 flex flex-wrap gap-6 print:hidden">
        <a href="{{ route('biaya.index', ['musim' => $musim->id]) }}" class="font-bold text-daun hover:text-tua">Lihat catatan biaya →</a>
        <a href="{{ route('panen.index', ['musim' => $musim->id]) }}" class="font-bold text-daun hover:text-tua">Lihat catatan panen →</a>
    </div>
</x-app-layout>