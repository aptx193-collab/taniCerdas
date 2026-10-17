@php
    $meta = config('kategori_biaya')[$kategori];
    $ubah = $biaya->exists;
    $kembali = route('biaya.index', ['musim' => $musim->id]);

    $jenisPilihan = [
        'pupuk' => ['Urea', 'NPK Phonska', 'ZA', 'SP-36', 'KCl', 'Organik'],
        'obat' => ['Insektisida', 'Herbisida', 'Fungisida'],
        'tenaga_kerja' => ['Olah tanah', 'Tanam', 'Penyiangan', 'Pemupukan', 'Penyemprotan', 'Panen'],
        'alat_mesin' => ['Sewa traktor', 'Sewa rontok', 'Sewa combine', 'Solar', 'Perbaikan alat'],
        'pengairan' => ['Iuran air irigasi', 'Sewa pompa', 'Solar pompa'],
    ][$kategori] ?? [];

    $satuanSaran = [
        'benih' => ['kg'], 'pupuk' => ['karung', 'kg', 'sak'], 'obat' => ['botol', 'liter', 'sachet'],
        'alat_mesin' => ['ha', 'jam', 'liter', 'unit'], 'pengairan' => ['musim', 'jam', 'liter'],
    ][$kategori] ?? [];

    $labelItem = ['benih' => 'Varietas padi', 'obat' => 'Nama produk (opsional)', 'lainnya' => 'Nama biaya'][$kategori] ?? null;

    $pilihMode = match ($kategori) {
        'tenaga_kerja' => ['harian' => 'Harian', 'borongan' => 'Borongan'],
        'alat_mesin' => ['satuan' => 'Per satuan', 'borongan' => 'Borongan'],
        default => [],
    };

    $kelasInput = 'mt-2 block w-full rounded-xl border-garis bg-white px-4 py-3 focus:border-tua focus:ring-tua';
@endphp

<x-app-layout>
    <a href="{{ $kembali }}" class="text-sm font-semibold text-muted hover:text-tua">← Kembali ke Biaya</a>

    <h1 class="mt-3 font-display text-5xl leading-none text-tua">{{ $ubah ? 'Ubah biaya' : 'Biaya ' . mb_strtolower($meta['label']) }}</h1>
    <p class="mt-2 text-muted">{{ $musim->lahan->nama_lahan }}, {{ $musim->nama }}. Total dihitung otomatis.</p>

    <form method="POST"
          action="{{ $ubah ? route('biaya.update', $biaya) : route('biaya.store') }}"
          x-data="{
              mode: @js(old('mode', $mode)),
              jumlah: @js(old('jumlah', $ubah && $biaya->jumlah ? (float) $biaya->jumlah : '')),
              harga: @js(old('harga_satuan', $biaya->harga_satuan)),
              orang: @js(old('jumlah_orang', $biaya->jumlah_orang)),
              hari: @js(old('hari_kerja', $biaya->hari_kerja)),
              biaya: @js(old('biaya', $ubah ? $biaya->biaya : '')),
              get total() {
                  const n = (v) => Number(v) || 0;
                  if (this.mode === 'harian') return n(this.orang) * n(this.hari) * n(this.harga);
                  if (this.mode === 'satuan') return Math.round(n(this.jumlah) * n(this.harga));
                  return n(this.biaya);
              }
          }"
          class="mt-8 max-w-xl space-y-6">
        @csrf
        @if ($ubah) @method('PUT') @endif

        <input type="hidden" name="kategori" value="{{ $kategori }}">
        <input type="hidden" name="mode" :value="mode">
        @unless ($ubah)
            <input type="hidden" name="musim_tanam_id" value="{{ $musim->id }}">
        @endunless
        @if ($kategori === 'sewa_lahan')
            <input type="hidden" name="item" value="Sewa lahan">
        @endif
        @error('kategori') <p class="text-sm font-semibold text-cabai">{{ $message }}</p> @enderror

        <div>
            <label for="tanggal" class="text-sm font-semibold text-muted">Tanggal</label>
            <input id="tanggal" name="tanggal" type="date" max="{{ now()->format('Y-m-d') }}"
                   value="{{ old('tanggal', $biaya->tanggal?->format('Y-m-d')) }}" class="{{ $kelasInput }}">
            @error('tanggal') <p class="mt-1 text-sm font-semibold text-cabai">{{ $message }}</p> @enderror
        </div>

        @if ($jenisPilihan)
            <div>
                <label for="jenis" class="text-sm font-semibold text-muted">Jenis</label>
                <select id="jenis" name="jenis" class="{{ $kelasInput }}">
                    @if ($biaya->jenis && ! in_array($biaya->jenis, $jenisPilihan))
                        <option value="{{ $biaya->jenis }}" selected>{{ $biaya->jenis }}</option>
                    @endif
                    @foreach ($jenisPilihan as $j)
                        <option value="{{ $j }}" @selected(old('jenis', $biaya->jenis) === $j)>{{ $j }}</option>
                    @endforeach
                </select>
                @error('jenis') <p class="mt-1 text-sm font-semibold text-cabai">{{ $message }}</p> @enderror
            </div>
        @endif

        @if ($labelItem)
            <div>
                <label for="item" class="text-sm font-semibold text-muted">{{ $labelItem }}</label>
                <input id="item" name="item" type="text" value="{{ old('item', $biaya->item) }}" class="{{ $kelasInput }}">
                @error('item') <p class="mt-1 text-sm font-semibold text-cabai">{{ $message }}</p> @enderror
            </div>
        @endif

        @if ($pilihMode)
            <div>
                <p class="text-sm font-semibold text-muted">{{ $kategori === 'tenaga_kerja' ? 'Cara bayar' : 'Sistem hitung' }}</p>
                <div class="mt-2 grid grid-cols-2 gap-2">
                    @foreach ($pilihMode as $nilai => $teks)
                        <button type="button" @click="mode = '{{ $nilai }}'"
                                :class="mode === '{{ $nilai }}' ? 'border-tua bg-tua text-white' : 'border-garis bg-white text-ink'"
                                class="rounded-xl border px-3 py-3 text-sm font-bold">{{ $teks }}</button>
                    @endforeach
                </div>
                @error('mode') <p class="mt-1 text-sm font-semibold text-cabai">{{ $message }}</p> @enderror
            </div>
        @endif

        <template x-if="mode === 'satuan'">
            <div class="space-y-6">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="jumlah" class="text-sm font-semibold text-muted">Jumlah</label>
                        <input id="jumlah" name="jumlah" type="number" step="any" min="0" x-model="jumlah" class="{{ $kelasInput }}">
                        @error('jumlah') <p class="mt-1 text-sm font-semibold text-cabai">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="satuan" class="text-sm font-semibold text-muted">Satuan</label>
                        <input id="satuan" name="satuan" type="text" list="saran-satuan"
                               value="{{ old('satuan', $biaya->satuan && $biaya->satuan !== 'borongan' ? $biaya->satuan : ($satuanSaran[0] ?? '')) }}" class="{{ $kelasInput }}">
                        <datalist id="saran-satuan">
                            @foreach ($satuanSaran as $s) <option value="{{ $s }}"> @endforeach
                        </datalist>
                        @error('satuan') <p class="mt-1 text-sm font-semibold text-cabai">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div>
                    <label for="harga_satuan" class="text-sm font-semibold text-muted">Harga per satuan (Rp)</label>
                    <input id="harga_satuan" name="harga_satuan" type="number" min="0" x-model="harga" placeholder="Contoh: 140000" class="{{ $kelasInput }}">
                    @error('harga_satuan') <p class="mt-1 text-sm font-semibold text-cabai">{{ $message }}</p> @enderror
                </div>
            </div>
        </template>

        <template x-if="mode === 'harian'">
            <div class="space-y-6">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="jumlah_orang" class="text-sm font-semibold text-muted">Jumlah orang</label>
                        <input id="jumlah_orang" name="jumlah_orang" type="number" min="1" x-model="orang" class="{{ $kelasInput }}">
                        @error('jumlah_orang') <p class="mt-1 text-sm font-semibold text-cabai">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="hari_kerja" class="text-sm font-semibold text-muted">Jumlah hari</label>
                        <input id="hari_kerja" name="hari_kerja" type="number" min="1" x-model="hari" class="{{ $kelasInput }}">
                        @error('hari_kerja') <p class="mt-1 text-sm font-semibold text-cabai">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div>
                    <label for="harga_satuan" class="text-sm font-semibold text-muted">Upah per orang per hari (Rp)</label>
                    <input id="harga_satuan" name="harga_satuan" type="number" min="0" x-model="harga" placeholder="Contoh: 100000" class="{{ $kelasInput }}">
                    @error('harga_satuan') <p class="mt-1 text-sm font-semibold text-cabai">{{ $message }}</p> @enderror
                </div>
            </div>
        </template>

        <template x-if="mode === 'borongan'">
            <div>
                <label for="biaya" class="text-sm font-semibold text-muted">Total biaya (Rp)</label>
                <input id="biaya" name="biaya" type="number" min="0" x-model="biaya" placeholder="Contoh: 1000000" class="{{ $kelasInput }}">
                @error('biaya') <p class="mt-1 text-sm font-semibold text-cabai">{{ $message }}</p> @enderror
            </div>
        </template>

        <div class="rounded-2xl border border-padi bg-white p-4">
            <p class="text-sm font-semibold text-muted">Total biaya (otomatis)</p>
            <p class="font-display text-4xl text-tua">Rp <span x-text="total.toLocaleString('id-ID')"></span></p>
        </div>

        <div>
            <label for="keterangan" class="text-sm font-semibold text-muted">Keterangan (opsional)</label>
            <input id="keterangan" name="keterangan" type="text" value="{{ old('keterangan', $biaya->keterangan) }}" class="{{ $kelasInput }}">
            @error('keterangan') <p class="mt-1 text-sm font-semibold text-cabai">{{ $message }}</p> @enderror
        </div>

        <div class="flex items-center gap-4 pt-2">
            <button type="submit" class="rounded-full bg-tua px-8 py-3 font-bold text-white hover:bg-daun">Simpan biaya</button>
            <a href="{{ $kembali }}" class="font-semibold text-muted hover:text-tua">Batal</a>
        </div>
    </form>
</x-app-layout>