@php $ubah = $musim->exists; @endphp

<x-app-layout>
    <a href="{{ route('musim-tanam.index') }}" class="text-sm font-semibold text-muted hover:text-tua">← Kembali ke Musim tanam</a>

    <h1 class="mt-3 font-display text-5xl leading-none text-tua">{{ $ubah ? 'Ubah musim tanam' : 'Tambah musim tanam' }}</h1>
    <p class="mt-2 text-muted">Pilih lahan, lalu isi jenis padi dan tanggal tanam.</p>

    <form method="POST"
          action="{{ $ubah ? route('musim-tanam.update', $musim) : route('musim-tanam.store') }}"
          x-data="{ lahan: '{{ old('lahan_id', $daftarLahan->first()->id ?? '') }}', info: @js($lahanInfo) }"
          class="mt-8 max-w-xl space-y-6">
        @csrf
        @if ($ubah) @method('PUT') @endif

        @if ($ubah)
            <div>
                <p class="text-sm font-semibold text-muted">Lahan</p>
                <p class="mt-2 rounded-xl bg-lembut px-4 py-3 font-semibold text-tua">{{ $musim->lahan->nama_lahan }}</p>
            </div>
        @else
            <div>
                <label for="lahan_id" class="text-sm font-semibold text-muted">Lahan</label>
                <select id="lahan_id" name="lahan_id" x-model="lahan"
                        class="mt-2 block w-full rounded-xl border-garis bg-white px-4 py-3 focus:border-tua focus:ring-tua">
                    @foreach ($daftarLahan as $lahan)
                        <option value="{{ $lahan->id }}">{{ $lahan->nama_lahan }}</option>
                    @endforeach
                </select>
                @error('lahan_id') <p class="mt-1 text-sm font-semibold text-cabai">{{ $message }}</p> @enderror
            </div>
        @endif

        <div>
            <label for="nama" class="text-sm font-semibold text-muted">Nama musim</label>
            <input id="nama" name="nama" type="text" list="saran-musim" value="{{ old('nama', $musim->nama) }}" placeholder="Contoh: MT 1"
                   class="mt-2 block w-full rounded-xl border-garis bg-white px-4 py-3 focus:border-tua focus:ring-tua">
            <datalist id="saran-musim"><option value="MT 1"><option value="MT 2"><option value="MT 3"></datalist>
            @error('nama') <p class="mt-1 text-sm font-semibold text-cabai">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="jenis_padi" class="text-sm font-semibold text-muted">Jenis padi</label>
            <input id="jenis_padi" name="jenis_padi" type="text" list="saran-padi" value="{{ old('jenis_padi', $musim->jenis_padi) }}" placeholder="Contoh: Ciherang"
                   class="mt-2 block w-full rounded-xl border-garis bg-white px-4 py-3 focus:border-tua focus:ring-tua">
            <datalist id="saran-padi"><option value="Ciherang"><option value="Inpari 32"><option value="Mekongga"><option value="IR 64"></datalist>
            @error('jenis_padi') <p class="mt-1 text-sm font-semibold text-cabai">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="tanggal_tanam" class="text-sm font-semibold text-muted">Tanggal tanam</label>
            <input id="tanggal_tanam" name="tanggal_tanam" type="date" value="{{ old('tanggal_tanam', $musim->tanggal_tanam?->format('Y-m-d')) }}"
                   class="mt-2 block w-full rounded-xl border-garis bg-white px-4 py-3 focus:border-tua focus:ring-tua">
            @error('tanggal_tanam') <p class="mt-1 text-sm font-semibold text-cabai">{{ $message }}</p> @enderror
        </div>

        @if ($ubah)
            <div>
                <label for="status" class="text-sm font-semibold text-muted">Status musim</label>
                <select id="status" name="status" class="mt-2 block w-full rounded-xl border-garis bg-white px-4 py-3 focus:border-tua focus:ring-tua">
                    <option value="berjalan" @selected(old('status', $musim->status) === 'berjalan')>Berjalan</option>
                    <option value="selesai" @selected(old('status', $musim->status) === 'selesai')>Selesai</option>
                </select>
            </div>
        @else
            <div x-show="info[lahan] && info[lahan].status === 'sewa'" x-transition class="rounded-xl border border-padi bg-white p-4 text-sm text-tua">
                Lahan ini berstatus sewa. Biaya sewa
                <strong x-text="'Rp ' + Number(info[lahan]?.sewa ?? 0).toLocaleString('id-ID')"></strong>
                akan tercatat otomatis sebagai biaya musim ini.
            </div>
        @endif

        <div class="flex items-center gap-4 pt-2">
            <button type="submit" class="rounded-full bg-tua px-8 py-3 font-bold text-white hover:bg-daun">Simpan musim tanam</button>
            <a href="{{ route('musim-tanam.index') }}" class="font-semibold text-muted hover:text-tua">Batal</a>
        </div>
    </form>
</x-app-layout>