@php
    $label = ['milik' => 'Milik sendiri', 'sewa' => 'Sewa', 'bagi_hasil' => 'Bagi hasil'];
    $warna = ['milik' => 'bg-daun text-white', 'sewa' => 'bg-langit text-white', 'bagi_hasil' => 'bg-padi text-tua'];
@endphp

<x-app-layout>
    <a href="{{ route('dashboard') }}" class="text-sm font-semibold text-muted hover:text-tua">← Kembali ke Beranda</a>

    <div class="mt-3 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="font-display text-5xl leading-none text-tua">Lahan saya</h1>
            <p class="mt-2 text-muted">Status lahan menentukan biaya apa yang perlu dicatat.</p>
        </div>
        <a href="{{ route('lahan.create') }}" class="rounded-full bg-tua px-6 py-3 font-bold text-white hover:bg-daun">+ Tambah lahan</a>
    </div>

    @if (session('sukses'))
        <div role="status" class="mt-6 rounded-xl bg-lembut px-4 py-3 text-sm font-semibold text-tua">{{ session('sukses') }}</div>
    @endif

    <ul class="mt-8 border-t border-garis">
        @forelse ($daftar as $lahan)
            <li class="flex flex-wrap items-center gap-4 border-b border-garis py-6">
                <div class="min-w-0 flex-1">
                    <p class="font-display text-3xl text-tua">{{ $lahan->nama_lahan }}</p>
                    <p class="mt-1 text-sm text-muted">
                        Luas {{ number_format($lahan->luas_m2 / 10000, 2, ',', '.') }} ha

                        @if ($lahan->status === 'sewa')
                            · Sewa Rp {{ number_format($lahan->biaya_sewa, 0, ',', '.') }} per musim
                        @elseif ($lahan->status === 'bagi_hasil')
                            · Bagian pemilik lahan {{ $lahan->persen_bagi_hasil }}%
                        @else
                            · Tanpa biaya sewa
                        @endif
                    </p>
                </div>
                <span class="rounded-full px-3 py-1 text-xs font-bold {{ $warna[$lahan->status] }}">{{ $label[$lahan->status] }}</span>
                <a href="{{ route('lahan.edit', $lahan) }}" class="text-sm font-bold text-daun hover:text-tua">Ubah</a>
                @php
                $konfirmasi = $lahan->musim_count > 0
                    ? "Hapus {$lahan->nama_lahan}? {$lahan->musim_count} musim tanam di lahan ini beserta semua biaya dan panennya IKUT TERHAPUS dan tidak bisa dikembalikan."
                    : "Hapus {$lahan->nama_lahan}?";
                @endphp
                <form method="POST" action="{{ route('lahan.destroy', $lahan) }}" onsubmit="return confirm(@js($konfirmasi))">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-sm font-bold text-cabai hover:underline">Hapus</button>
                </form>
            </li>
        @empty
            <li class="py-16 text-center">
                <p class="font-display text-4xl text-tua">Belum ada lahan</p>
                <p class="mt-2 text-muted">Tambahkan lahan pertama Anda untuk mulai mencatat.</p>
                <a href="{{ route('musim-tanam.index') }}" class="mt-2 inline-block text-sm font-bold text-daun hover:text-tua">Lihat musim tanam →</a>
                <a href="{{ route('lahan.create') }}" class="mt-6 inline-block rounded-full bg-tua px-6 py-3 font-bold text-white hover:bg-daun">+ Tambah lahan</a>
            </li>
        @endforelse
    </ul>
</x-app-layout>