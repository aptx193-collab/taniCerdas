@php
    $chip = fn ($aktif) => 'shrink-0 rounded-full border px-4 py-2 text-sm font-bold ' . ($aktif ? 'border-tua bg-tua text-white' : 'border-garis bg-white text-ink');
@endphp

<x-app-layout>
    <h1 class="font-display text-5xl leading-none text-tua">Log AI</h1>
    <p class="mt-2 text-muted">Riwayat pemakaian fitur kalimat. Isi kalimat dan isi balasan AI sengaja tidak ditampilkan demi privasi petani.</p>

    <div class="mt-6 flex gap-2 overflow-x-auto pb-1">
        <a href="{{ route('admin.log-ai.index') }}" class="{{ $chip(! $status) }}">Semua</a>
        <a href="{{ route('admin.log-ai.index', ['status' => 'berhasil']) }}" class="{{ $chip($status === 'berhasil') }}">Berhasil</a>
        <a href="{{ route('admin.log-ai.index', ['status' => 'gagal']) }}" class="{{ $chip($status === 'gagal') }}">Gagal</a>
    </div>

    <div class="mt-6 overflow-x-auto">
        <table class="w-full min-w-[820px] text-left text-sm">
            <thead class="border-b border-garis text-muted">
                <tr>
                    <th class="py-3 pr-4 font-semibold">Waktu</th>
                    <th class="py-3 pr-4 font-semibold">Pengguna</th>
                    <th class="py-3 pr-4 font-semibold">Status</th>
                    <th class="py-3 pr-4 text-right font-semibold">Biaya terbaca</th>
                    <th class="py-3 pr-4 text-right font-semibold">Respons</th>
                    <th class="py-3 pr-4 font-semibold">Disimpan</th>
                    <th class="py-3 pr-4 font-semibold">Dikoreksi</th>
                    <th class="py-3 font-semibold">Keterangan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-garis">
                @forelse ($daftar as $log)
                    @php
                        $berhasil = $log->status === 'berhasil';
                        $disimpan = (bool) $log->disimpan_pada;
                    @endphp
                    <tr>
                        <td class="whitespace-nowrap py-3 pr-4 text-muted">{{ $log->created_at->translatedFormat('j M Y, H:i') }}</td>
                        <td class="py-3 pr-4">
                            <span class="block font-bold">{{ $log->user->name }}</span>
                            <span class="text-muted">{{ $log->user->email }}</span>
                        </td>
                        <td class="py-3 pr-4">
                            <span class="rounded-full px-3 py-1 text-xs font-bold {{ $berhasil ? 'bg-daun text-white' : 'bg-cabai text-white' }}">{{ $berhasil ? 'Berhasil' : 'Gagal' }}</span>
                        </td>
                        <td class="py-3 pr-4 text-right">{{ $berhasil ? count($log->output_json['entri'] ?? []) : '-' }}</td>
                        <td class="whitespace-nowrap py-3 pr-4 text-right">{{ $log->waktu_respon_ms ? number_format($log->waktu_respon_ms / 1000, 1, ',', '.') . ' dtk' : '-' }}</td>
                        <td class="py-3 pr-4">{{ $disimpan ? 'Ya' : ($berhasil ? 'Belum' : '-') }}</td>
                        <td class="py-3 pr-4">{{ $disimpan ? ($log->dikoreksi ? 'Ya' : 'Tidak') : '-' }}</td>
                        <td class="py-3 text-muted">{{ $log->jenisGalat() ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="py-12 text-center text-muted">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $daftar->links() }}</div>
</x-app-layout>