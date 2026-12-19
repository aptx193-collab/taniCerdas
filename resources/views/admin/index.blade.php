@php
    $angka = fn ($n) => number_format($n, 0, ',', '.');
    $kolomPengguna = [
        ['Petani terdaftar', $angka($jumlahPetani), 'akun berperan petani'],
        ['Baru 7 hari terakhir', $angka($baru7Hari), 'petani yang mendaftar'],
        ['Admin', $angka($jumlahAdmin), 'akun pengelola'],
    ];
    $kolomAi = [
        ['Pemanggilan AI', $angka($totalAi), $angka($penggunaAi) . ' pengguna pernah memakai'],
        ['Berhasil', $persenBerhasil !== null ? $persenBerhasil . '%' : '-', $angka($berhasil) . ' berhasil, ' . $angka($gagal) . ' gagal'],
        ['Waktu respons rata-rata', $rataDetik !== null ? number_format($rataDetik, 1, ',', '.') . ' dtk' : '-', 'dari pemanggilan yang berhasil'],
        ['Dikoreksi petani', $persenDikoreksi !== null ? $persenDikoreksi . '%' : '-', 'dari ' . $angka($disimpan) . ' catatan yang disimpan'],
    ];
@endphp

<x-app-layout>
    <h1 class="font-display text-5xl leading-none text-tua">Ringkasan admin</h1>
    <p class="mt-2 text-muted">Pantau pengguna dan pemakaian fitur AI.</p>

    <div class="mt-6 rounded-xl border border-padi bg-white px-4 py-3 text-sm text-tua">
        Demi privasi petani, halaman admin hanya menampilkan jumlah dan status. Lahan, biaya, panen, dan isi kalimat yang ditulis petani tidak dapat dilihat dari sini.
    </div>

    <h2 class="mt-10 font-display text-3xl text-tua">Pengguna</h2>
    <dl class="mt-4 grid grid-cols-1 divide-y divide-garis border-y border-garis sm:grid-cols-3 sm:divide-x sm:divide-y-0">
        @foreach ($kolomPengguna as [$nama, $nilai, $ket])
            <div class="py-5 sm:px-6 sm:first:pl-0">
                <dt class="text-sm font-semibold text-muted">{{ $nama }}</dt>
                <dd class="mt-1 font-display text-5xl text-tua">{{ $nilai }}</dd>
                <p class="mt-1 text-sm text-muted">{{ $ket }}</p>
            </div>
        @endforeach
    </dl>
    <a href="{{ route('admin.pengguna.index') }}" class="mt-4 inline-block font-bold text-daun hover:text-tua">Lihat daftar pengguna →</a>

    <h2 class="mt-12 font-display text-3xl text-tua">Pemakaian AI</h2>
    <dl class="mt-4 grid grid-cols-1 divide-y divide-garis border-y border-garis sm:grid-cols-2 sm:divide-x sm:divide-y-0 lg:grid-cols-4">
        @foreach ($kolomAi as [$nama, $nilai, $ket])
            <div class="py-5 sm:px-6 sm:first:pl-0">
                <dt class="text-sm font-semibold text-muted">{{ $nama }}</dt>
                <dd class="mt-1 font-display text-5xl text-tua">{{ $nilai }}</dd>
                <p class="mt-1 text-sm text-muted">{{ $ket }}</p>
            </div>
        @endforeach
    </dl>

    <div class="mt-10 flex items-end justify-between gap-4">
        <h2 class="font-display text-3xl text-tua">Pemanggilan terbaru</h2>
        <a href="{{ route('admin.log-ai.index') }}" class="text-sm font-bold text-daun hover:text-tua">Lihat semua →</a>
    </div>
    <ul class="mt-4 border-t border-garis">
        @forelse ($terbaru as $log)
            <li class="flex flex-wrap items-center gap-3 border-b border-garis py-4">
                <div class="min-w-0 flex-1">
                    <p class="font-bold">{{ $log->user->name }}</p>
                    <p class="text-sm text-muted">{{ $log->created_at->translatedFormat('j M Y, H:i') }}</p>
                </div>
                <span class="rounded-full px-3 py-1 text-xs font-bold {{ $log->status === 'berhasil' ? 'bg-daun text-white' : 'bg-cabai text-white' }}">
                    {{ $log->status === 'berhasil' ? 'Berhasil' : 'Gagal' }}
                </span>
            </li>
        @empty
            <li class="py-10 text-center text-muted">Belum ada pemanggilan AI.</li>
        @endforelse
    </ul>
</x-app-layout>