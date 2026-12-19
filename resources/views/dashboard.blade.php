@php
    $kat = config('kategori_biaya');
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $angka = fn ($n) => rtrim(rtrim(number_format($n, 2, ',', '.'), '0'), ',');

    $r = $ringkasan;
    $totalBiaya = $r['total_biaya'] ?? 0;
    $perKategori = $r['per_kategori'] ?? [];
    $sudahPanen = $r && $r['sudah_panen'];
    $berjalan = $musim && $musim->status === 'berjalan';
    $mid = $musim ? ['musim' => $musim->id] : [];

    $tahap = ! $jumlahLahan ? 'lahan' : (! $jumlahMusim ? 'musim' : ($berjalan ? 'siap' : 'selesai'));

    if ($sudahPanen) {
        $untung = $r['untung_bersih'];
        $teksUntung = collect([
            $r['margin_persen'] !== null ? 'Margin ' . $r['margin_persen'] . '%' : null,
            $r['biaya_per_kg'] !== null ? 'biaya ' . $rp($r['biaya_per_kg']) . ' per kg' : null,
        ])->filter()->implode(', ');
        $dasar = ['label' => $berjalan ? 'Untung bersih sementara' : 'Untung bersih ' . $musim->nama, 'judul' => ($untung < 0 ? '-' : '') . $rp(abs($untung)), 'teks' => $teksUntung];
    } else {
        $dasar = ['label' => $berjalan ? 'Biaya musim ini sejauh ini' : $musim?->nama . ' sudah selesai', 'judul' => $rp($totalBiaya), 'teks' => 'Untung bersih terhitung setelah panen dicatat.'];
    }

    // Tombol kuning: ikut musim yang sedang tampil.
    $hero = match (true) {
        $tahap === 'lahan' => ['label' => 'Langkah pertama', 'judul' => 'Belum ada lahan', 'teks' => 'Tambahkan lahan dan pilih statusnya: milik sendiri, sewa, atau bagi hasil.', 'cta' => 'Tambah lahan', 'url' => route('lahan.create')],
        $tahap === 'musim' => ['label' => 'Langkah berikutnya', 'judul' => 'Belum ada musim tanam', 'teks' => 'Mulai musim tanam agar biaya dan panen punya tempat.', 'cta' => 'Mulai musim tanam', 'url' => route('musim-tanam.create')],
        $tahap === 'selesai' && $adaBerjalan => ['teks' => 'Ini musim yang sudah selesai. Catat biaya akan masuk ke musim yang sedang berjalan.', 'cta' => '+ Catat biaya', 'url' => route('catat.index')] + $dasar,
        $tahap === 'selesai' => $dasar + ['cta' => 'Mulai musim baru', 'url' => route('musim-tanam.create')],
        default => $dasar + ['cta' => '+ Catat biaya', 'url' => route('catat.index', $mid)],
    };

    $langkah = [
        ['Tambah lahan', 'Catat lahan dan statusnya: milik sendiri, sewa, atau bagi hasil.', $jumlahLahan > 0],
        ['Mulai musim tanam', 'Tentukan jenis padi dan tanggal tanam.', $jumlahMusim > 0],
        ['Catat biaya pertama', 'Pilih jenis biaya, lalu isi jumlah dan harganya.', $catatanSendiri > 0],
    ];
    $sudahAdaAktif = false;
@endphp

<x-app-layout>
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="font-display text-2xl italic text-muted">Selamat datang,</p>
            <h1 class="font-display text-5xl leading-none text-tua lg:text-6xl">{{ Auth::user()->name }}</h1>
        </div>
        @if ($jumlahMusim)
            <select onchange="location = this.value" aria-label="Pilih musim tanam"
                    class="rounded-full border-garis bg-white px-4 py-2 text-sm font-semibold text-muted focus:border-tua focus:ring-tua">
                @foreach ($musimList as $m)
                    <option value="{{ route('dashboard', ['musim' => $m->id]) }}" @selected($m->id === $musim->id)>
                        {{ $m->label }} ({{ $m->status === 'berjalan' ? 'berjalan' : 'selesai' }})
                    </option>
                @endforeach
            </select>
        @else
            <span class="rounded-full border border-garis px-4 py-2 text-sm font-semibold text-muted">Belum ada musim tanam</span>
        @endif
    </div>

    <section class="relative mt-8 overflow-hidden rounded-3xl bg-tua p-7 text-white lg:p-10">
        <div class="pointer-events-none absolute inset-0" style="background-image: repeating-linear-gradient(115deg, rgba(255,255,255,.05) 0 2px, transparent 2px 16px)"></div>
        <div class="pointer-events-none absolute -right-20 -top-20 h-60 w-60 rounded-full bg-padi"></div>
        <div class="relative">
            <p class="text-sm font-semibold text-white/70">{{ $hero['label'] }}</p>
            <p class="mt-2 font-display text-6xl leading-none lg:text-7xl">{{ $hero['judul'] }}</p>
            <p class="mt-4 max-w-md text-white/70">{{ $hero['teks'] }}</p>
            <div class="mt-7">
                <a href="{{ $hero['url'] }}" class="inline-flex items-center gap-2 rounded-full bg-padi px-6 py-3 font-bold text-tua hover:brightness-105">{{ $hero['cta'] }}</a>
            </div>
        </div>
    </section>

    {{-- Pintasan khusus HP; di laptop sudah ada di sidebar --}}
    <nav class="mt-6 grid grid-cols-3 gap-3 lg:hidden" aria-label="Usaha tani">
        @foreach ([
            ['Lahan saya', 'lahan', route('lahan.index'), $jumlahLahan . ' lahan'],
            ['Musim tanam', 'tunas', route('musim-tanam.index'), $jumlahMusim . ' musim'],
            ['Biaya', 'koin', route('biaya.index', $mid), $jumlahMusim ? $rp($totalBiaya) : 'Belum ada'],
        ] as [$nama, $ikon, $url, $ket])
            <a href="{{ $url }}" class="flex flex-col items-center gap-2 rounded-2xl border border-garis bg-white px-2 py-4 text-center hover:border-tua">
                <span class="flex h-11 w-11 items-center justify-center rounded-full bg-lembut text-tua"><x-icon :name="$ikon" class="h-6 w-6" /></span>
                <span class="text-sm font-bold">{{ $nama }}</span>
                <span class="text-xs text-muted">{{ $ket }}</span>
            </a>
        @endforeach
    </nav>

    @if ($jumlahMusim)
        <dl class="mt-8 grid grid-cols-1 divide-y divide-garis border-y border-garis lg:grid-cols-3 lg:divide-x lg:divide-y-0">
            <div class="py-6 lg:px-8 lg:first:pl-0">
                <dt class="text-sm font-semibold text-muted">Pendapatan</dt>
                <dd class="mt-1 font-display text-5xl text-daun">{{ $rp($r['pendapatan_petani']) }}</dd>
                <p class="mt-1 text-sm text-muted">
                    @if (! $sudahPanen)
                        Muncul setelah panen dicatat
                    @elseif ($r['bagian_pemilik'] > 0)
                        Setelah bagian pemilik lahan {{ $rp($r['bagian_pemilik']) }}
                    @else
                        {{ $angka($r['total_berat_kg']) }} kg panen
                    @endif
                </p>
            </div>
            <div class="py-6 lg:px-8">
                <dt class="text-sm font-semibold text-muted">Total biaya</dt>
                <dd class="mt-1 font-display text-5xl text-langit">{{ $rp($totalBiaya) }}</dd>
                <p class="mt-1 text-sm text-muted">
                    {{ $jumlahCatatan }} catatan ·
                    <a href="{{ route('biaya.index', $mid) }}" class="font-semibold text-langit hover:underline">Lihat</a>
                </p>
            </div>
            <div class="py-6 lg:px-8">
                <dt class="text-sm font-semibold text-muted">Biaya per kg gabah</dt>
                <dd class="mt-1 font-display text-5xl text-tua">{{ $rp($r['biaya_per_kg'] ?? 0) }}</dd>
                <p class="mt-1 text-sm text-muted">{{ $sudahPanen ? 'Total biaya dibagi total kg panen' : 'Terisi setelah panen dicatat' }}</p>
            </div>
        </dl>
    @endif

    <div class="mt-12 grid gap-12 lg:grid-cols-5">
        <section class="{{ $jumlahMusim ? 'lg:col-span-3' : 'lg:col-span-5' }}">
            @if ($catatanSendiri === 0)
                <h2 class="font-display text-3xl text-tua">Langkah awal</h2>
                <ol class="mt-4">
                    @foreach ($langkah as $i => [$judul, $ket, $selesai])
                        @php
                            $aktif = ! $selesai && ! $sudahAdaAktif;
                            if (! $selesai) { $sudahAdaAktif = true; }
                        @endphp
                        <li class="flex items-start gap-5 border-t border-garis py-5 {{ $loop->last ? 'border-b' : '' }} {{ ! $selesai && ! $aktif ? 'opacity-60' : '' }}">
                            <span class="w-8 font-display text-4xl leading-none text-daun">{{ $selesai ? '✓' : $i + 1 }}</span>
                            <div class="flex-1">
                                <p class="font-bold">{{ $judul }}</p>
                                <p class="text-sm text-muted">{{ $ket }}</p>
                            </div>
                            @if ($aktif)
                                <span class="rounded-full bg-lembut px-3 py-1 text-xs font-bold text-tua">Sekarang</span>
                            @endif
                        </li>
                    @endforeach
                </ol>
            @else
                <div class="flex items-end justify-between">
                    <h2 class="font-display text-3xl text-tua">Catatan terbaru</h2>
                    <a href="{{ route('biaya.index', $mid) }}" class="text-sm font-bold text-daun hover:text-tua">Lihat semua →</a>
                </div>
                <ul class="mt-4 border-t border-garis">
                    @foreach ($terbaru as $b)
                        <li class="flex items-center gap-4 border-b border-garis py-4">
                            <span class="h-3 w-3 shrink-0 rounded-full" style="background-color: {{ $kat[$b->kategori]['warna'] }}"></span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate font-bold">{{ $b->item }}</p>
                                <p class="text-sm text-muted">{{ $kat[$b->kategori]['label'] }} · {{ $b->tanggal->translatedFormat('j M Y') }}</p>
                            </div>
                            <p class="font-display text-2xl text-tua">{{ $rp($b->biaya) }}</p>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        @if ($jumlahMusim)
            <section class="lg:col-span-2">
                <div class="flex items-end justify-between gap-4">
                    <h2 class="font-display text-3xl text-tua">Ke mana uang keluar</h2>
                    <a href="{{ route('laporan.index', $mid) }}" class="text-sm font-bold text-daun hover:text-tua">Laporan →</a>
                </div>
                <div class="mt-4 flex h-3 overflow-hidden rounded-full bg-lembut">
                    @if ($totalBiaya > 0)
                        @foreach ($kat as $kode => $meta)
                            @php $nilai = (int) ($perKategori[$kode] ?? 0); @endphp
                            @if ($nilai > 0)
                                <span style="width: {{ $nilai / $totalBiaya * 100 }}%; background-color: {{ $meta['warna'] }}"></span>
                            @endif
                        @endforeach
                    @endif
                </div>
                <ul class="mt-4 divide-y divide-garis text-sm">
                    @foreach ($kat as $kode => $meta)
                        @php $nilai = (int) ($perKategori[$kode] ?? 0); @endphp
                        <li class="flex items-center gap-3 py-2.5">
                            <span class="h-2.5 w-2.5 rounded-full" style="background-color: {{ $meta['warna'] }}"></span>
                            <span class="flex-1">{{ $meta['label'] }}</span>
                            <span class="font-semibold {{ $nilai > 0 ? 'text-ink' : 'text-muted' }}">{{ $rp($nilai) }}</span>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif
    </div>
</x-app-layout>