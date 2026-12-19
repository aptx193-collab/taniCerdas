@php
    $ubah = $panen->exists;
    $persen = $musim->lahan->status === 'bagi_hasil' ? (int) $musim->lahan->persen_bagi_hasil : 0;
    $kelasInput = 'mt-2 block w-full rounded-xl border-garis bg-white px-4 py-3 focus:border-tua focus:ring-tua';
    $kembali = route('panen.index', ['musim' => $musim->id]);
    $errKarung = collect($errors->get('karung.*'))->flatten()->unique()->first();
@endphp

<x-app-layout>
    <a href="{{ $kembali }}" class="text-sm font-semibold text-muted hover:text-tua">← Kembali ke Panen</a>

    <h1 class="mt-3 font-display text-5xl leading-none text-tua">{{ $ubah ? 'Ubah panen' : 'Catat panen' }}</h1>
    <p class="mt-2 text-muted">{{ $musim->lahan->nama_lahan }}, {{ $musim->nama }}. Isi berat tiap karung, totalnya terhitung otomatis.</p>

    <form method="POST"
          action="{{ $ubah ? route('panen.update', $panen) : route('panen.store') }}"
          x-data="{
              harga: @js(old('harga_per_kg', $panen->harga_per_kg)),
              karung: @js(old('karung', $karungAwal)),
              standar: 100,
              isiCepat() { for (let n = 0; n < 10; n++) this.karung.push(Number(this.standar) || 100); },
              persen: {{ $persen }},
              get terisi() { return this.karung.filter(v => Number(v) > 0).length; },
              get totalKg() { return this.karung.reduce((a, v) => a + (Number(v) || 0), 0); },
              get kotor() { return Math.round(this.totalKg * (Number(this.harga) || 0)); },
              get pemilik() { return Math.round(this.kotor * this.persen / 100); },
              rp(n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); }
          }"
          class="mt-8 max-w-xl space-y-6">
        @csrf
        @if ($ubah) @method('PUT') @endif
        @unless ($ubah)
            <input type="hidden" name="musim_tanam_id" value="{{ $musim->id }}">
        @endunless

        <div>
            <label for="tanggal_panen" class="text-sm font-semibold text-muted">Tanggal panen</label>
            <input id="tanggal_panen" name="tanggal_panen" type="date" max="{{ now()->format('Y-m-d') }}"
                   value="{{ old('tanggal_panen', $panen->tanggal_panen?->format('Y-m-d')) }}" class="{{ $kelasInput }}">
            @error('tanggal_panen') <p class="mt-1 text-sm font-semibold text-cabai">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="harga_per_kg" class="text-sm font-semibold text-muted">Harga gabah per kg (Rp)</label>
            <input id="harga_per_kg" name="harga_per_kg" type="number" min="1" x-model="harga" placeholder="Contoh: 6500" class="{{ $kelasInput }}">
            @error('harga_per_kg') <p class="mt-1 text-sm font-semibold text-cabai">{{ $message }}</p> @enderror
        </div>

        <div>
            <p class="text-sm font-semibold text-muted">Berat tiap karung (kg)</p>
            <div class="mt-2 space-y-2">
                <template x-for="(berat, i) in karung" :key="i">
                    <div class="flex items-center gap-3">
                        <span class="w-24 text-sm text-muted" x-text="'Karung ' + (i + 1)"></span>
                        <input type="number" step="any" min="0" name="karung[]" x-model="karung[i]" inputmode="decimal"
                               class="block w-full rounded-xl border-garis bg-white px-4 py-2 focus:border-tua focus:ring-tua">
                        <button type="button" @click="karung.splice(i, 1)" class="px-2 text-lg font-bold text-cabai" aria-label="Hapus karung">×</button>
                    </div>
                </template>
            </div>
            @if ($errKarung) <p class="mt-2 text-sm font-semibold text-cabai">{{ $errKarung }}</p> @endif
            @error('karung') <p class="mt-2 text-sm font-semibold text-cabai">{{ $message }}</p> @enderror

            <div class="mt-3 flex flex-wrap items-center gap-3">
                <button type="button" @click="karung.push('')" class="rounded-full border border-dashed border-daun px-4 py-2 text-sm font-bold text-tua">+ Tambah karung</button>
                <button type="button" @click="isiCepat()" class="rounded-full bg-lembut px-4 py-2 text-sm font-bold text-tua">
                    Isi cepat: 10 karung
                </button>
                <label class="flex items-center gap-2 text-sm text-muted">
                     <input type="number" min="1" x-model="standar" class="w-20 rounded-lg border-garis px-2 py-1 text-sm focus:border-tua focus:ring-tua"> kg
                </label>
            </div>
        </div>

        <div class="rounded-2xl border border-padi bg-white p-4">
            <p class="text-sm text-muted"><span x-text="terisi"></span> karung, <span x-text="totalKg.toLocaleString('id-ID')"></span> kg × <span x-text="rp(Number(harga) || 0)"></span></p>
            <p class="font-display text-4xl text-tua" x-text="rp(kotor)"></p>
            <template x-if="persen > 0">
                <p class="mt-1 text-sm text-muted">
                    Bagian pemilik lahan (<span x-text="persen"></span>%): <span x-text="rp(pemilik)"></span>.
                    Untuk petani: <strong x-text="rp(kotor - pemilik)"></strong>
                </p>
            </template>
        </div>

        <div class="flex items-center gap-4 pt-2">
            <button type="submit" class="rounded-full bg-tua px-8 py-3 font-bold text-white hover:bg-daun">Simpan panen</button>
            <a href="{{ $kembali }}" class="font-semibold text-muted hover:text-tua">Batal</a>
        </div>
    </form>
</x-app-layout>