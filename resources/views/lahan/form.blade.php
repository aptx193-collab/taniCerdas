@php $ubah = $lahan->exists; @endphp

<x-app-layout>
    <a href="{{ route('lahan.index') }}" class="text-sm font-semibold text-muted hover:text-tua">← Kembali ke Lahan saya</a>

    <h1 class="mt-3 font-display text-5xl leading-none text-tua">{{ $ubah ? 'Ubah lahan' : 'Tambah lahan' }}</h1>
    <p class="mt-2 text-muted">Pilih status lahan dulu. Kolom biaya muncul sesuai status yang dipilih.</p>

    <form method="POST"
          action="{{ $ubah ? route('lahan.update', $lahan) : route('lahan.store') }}"
          x-data="{ status: '{{ old('status', $lahan->status ?? 'sewa') }}' }"
          class="mt-8 max-w-xl space-y-6">
        @csrf
        @if ($ubah) @method('PUT') @endif

        <div>
            <label for="nama_lahan" class="text-sm font-semibold text-muted">Nama lahan</label>
            <input id="nama_lahan" name="nama_lahan" type="text" value="{{ old('nama_lahan', $lahan->nama_lahan) }}" placeholder="Contoh: Sawah Kulon"
                   class="mt-2 block w-full rounded-xl border-garis bg-white px-4 py-3 focus:border-tua focus:ring-tua">
            @error('nama_lahan') <p class="mt-1 text-sm font-semibold text-cabai">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="luas_m2" class="text-sm font-semibold text-muted">Luas (m²)</label>
            <input id="luas_m2" name="luas_m2" type="number" min="1" value="{{ old('luas_m2', $lahan->luas_m2) }}" placeholder="Contoh: 5000"
                   class="mt-2 block w-full rounded-xl border-garis bg-white px-4 py-3 focus:border-tua focus:ring-tua">
            <p class="mt-1 text-sm text-muted">10.000 m² sama dengan 1 hektar.</p>
            @error('luas_m2') <p class="mt-1 text-sm font-semibold text-cabai">{{ $message }}</p> @enderror
        </div>

        <div>
            <p class="text-sm font-semibold text-muted">Status lahan</p>
            <div class="mt-2 grid grid-cols-3 gap-2">
                <template x-for="opsi in [['milik', 'Milik sendiri'], ['sewa', 'Sewa'], ['bagi_hasil', 'Bagi hasil']]" :key="opsi[0]">
                    <button type="button" @click="status = opsi[0]"
                            :class="status === opsi[0] ? 'border-tua bg-tua text-white' : 'border-garis bg-white text-ink'"
                            class="rounded-xl border px-3 py-3 text-sm font-bold" x-text="opsi[1]"></button>
                </template>
            </div>
            <input type="hidden" name="status" :value="status">
            @error('status') <p class="mt-1 text-sm font-semibold text-cabai">{{ $message }}</p> @enderror
        </div>

        <div x-show="status === 'milik'" x-transition class="rounded-xl bg-lembut p-4 text-sm text-tua">
            Lahan milik sendiri tidak punya biaya sewa, jadi kolom sewa tidak perlu diisi.
        </div>

        <div x-show="status === 'sewa'" x-transition>
            <label for="biaya_sewa" class="text-sm font-semibold text-muted">Biaya sewa per musim (Rp)</label>
            <input id="biaya_sewa" name="biaya_sewa" type="number" min="0" value="{{ old('biaya_sewa', $lahan->biaya_sewa) }}" placeholder="Contoh: 1500000"
                   class="mt-2 block w-full rounded-xl border-padi bg-white px-4 py-3 focus:border-tua focus:ring-tua">
            <p class="mt-1 text-sm text-muted">Kolom ini muncul karena status Sewa. Isi rupiah penuh, tanpa titik.</p>
            @error('biaya_sewa') <p class="mt-1 text-sm font-semibold text-cabai">{{ $message }}</p> @enderror
        </div>

        <div x-show="status === 'bagi_hasil'" x-transition>
            <label for="persen_bagi_hasil" class="text-sm font-semibold text-muted">Bagian pemilik lahan (%)</label>
            <input id="persen_bagi_hasil" name="persen_bagi_hasil" type="number" min="1" max="100" value="{{ old('persen_bagi_hasil', $lahan->persen_bagi_hasil) }}" placeholder="Contoh: 50"
                   class="mt-2 block w-full rounded-xl border-padi bg-white px-4 py-3 focus:border-tua focus:ring-tua">
            <p class="mt-1 text-sm text-muted">Muncul karena status Bagi hasil. Pendapatan dikurangi bagian pemilik lahan.</p>
            @error('persen_bagi_hasil') <p class="mt-1 text-sm font-semibold text-cabai">{{ $message }}</p> @enderror
        </div>

        <div class="flex items-center gap-4 pt-2">
            <button type="submit" class="rounded-full bg-tua px-8 py-3 font-bold text-white hover:bg-daun">Simpan lahan</button>
            <a href="{{ route('lahan.index') }}" class="font-semibold text-muted hover:text-tua">Batal</a>
        </div>
    </form>
</x-app-layout>