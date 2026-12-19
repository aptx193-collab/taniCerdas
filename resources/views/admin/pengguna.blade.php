<x-app-layout>
    <h1 class="font-display text-5xl leading-none text-tua">Pengguna</h1>
    <p class="mt-2 text-muted">Daftar akun terdaftar. Yang tampil hanya identitas dan jumlah data, bukan isinya.</p>

    <form method="GET" action="{{ route('admin.pengguna.index') }}" class="mt-6 flex max-w-md gap-2">
        <input type="search" name="cari" value="{{ $cari }}" placeholder="Cari nama atau email" maxlength="50" aria-label="Cari pengguna"
               class="block w-full rounded-xl border-garis bg-white px-4 py-2.5 focus:border-tua focus:ring-tua">
        <button type="submit" class="rounded-full bg-tua px-5 py-2.5 font-bold text-white hover:bg-daun">Cari</button>
    </form>
    @if ($cari !== '')
        <p class="mt-3 text-sm text-muted">Hasil untuk "{{ $cari }}". <a href="{{ route('admin.pengguna.index') }}" class="font-bold text-daun hover:text-tua">Hapus pencarian</a></p>
    @endif

    <div class="mt-6 overflow-x-auto">
        <table class="w-full min-w-[720px] text-left text-sm">
            <thead class="border-b border-garis text-muted">
                <tr>
                    <th class="py-3 pr-4 font-semibold">Nama</th>
                    <th class="py-3 pr-4 font-semibold">Email</th>
                    <th class="py-3 pr-4 font-semibold">Peran</th>
                    <th class="py-3 pr-4 font-semibold">Terdaftar</th>
                    <th class="py-3 pr-4 text-right font-semibold">Lahan</th>
                    <th class="py-3 pr-4 text-right font-semibold">Musim</th>
                    <th class="py-3 text-right font-semibold">Pemakaian AI</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-garis">
                @forelse ($daftar as $u)
                    <tr>
                        <td class="py-3 pr-4 font-bold">{{ $u->name }}@if ($u->is(auth()->user())) <span class="font-normal text-muted">(kamu)</span>@endif</td>
                        <td class="py-3 pr-4 text-muted">{{ $u->email }}</td>
                        <td class="py-3 pr-4">
                            <span class="rounded-full px-3 py-1 text-xs font-bold {{ $u->adalahAdmin() ? 'bg-tua text-white' : 'bg-lembut text-tua' }}">{{ $u->adalahAdmin() ? 'Admin' : 'Petani' }}</span>
                        </td>
                        <td class="py-3 pr-4 text-muted">{{ $u->created_at->translatedFormat('j M Y') }}</td>
                        <td class="py-3 pr-4 text-right">{{ $u->lahan_count }}</td>
                        <td class="py-3 pr-4 text-right">{{ $u->musim_count }}</td>
                        <td class="py-3 text-right">{{ $u->ai_logs_count }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="py-12 text-center text-muted">Tidak ada pengguna yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $daftar->links() }}</div>
</x-app-layout>