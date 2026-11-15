@php
    $kat = collect(config('kategori_biaya'))
        ->when($musim->lahan->status !== 'sewa', fn ($c) => $c->except('sewa_lahan'))
        ->map(fn ($m) => $m['label'])
        ->all();
    $contoh = ['beli urea 5 karung 450rb', 'upah tanam 6 orang 600rb', 'sewa traktor 0,5 ha 450rb, beli solar 20 liter 136rb'];
    $isi = 'block w-full rounded-xl border-garis bg-white px-3 py-2 text-sm focus:border-tua focus:ring-tua';
@endphp

<x-app-layout>
    <a href="{{ route('dashboard', ['musim' => $musim->id]) }}" class="text-sm font-semibold text-muted hover:text-tua">← Kembali ke Beranda</a>

    <h1 class="mt-3 font-display text-5xl leading-none text-tua">Catat dengan kalimat</h1>
    <p class="mt-2 text-muted">
        Untuk: <strong class="text-tua">{{ $musim->label }}</strong>
        @if ($jumlahBerjalan > 1)
            · <a href="{{ route('catat.index', ['pilih' => 1]) }}" class="font-bold text-daun hover:text-tua">Ganti</a>
        @endif
    </p>

    @if ($musim->status === 'selesai')
        <div role="status" class="mt-6 rounded-xl border border-padi bg-white px-4 py-3 text-sm font-semibold text-tua">
            {{ $musim->nama_tahun }} sudah selesai. Biaya yang dicatat di sini akan masuk ke musim itu.
        </div>
    @endif

    @unless ($apiSiap)
        <div role="status" class="mt-6 rounded-xl border border-padi bg-white px-4 py-3 text-sm font-semibold text-tua">
            Layanan AI belum diatur (kunci API kosong). Kamu tetap bisa
            <a href="{{ route('biaya.pilih', ['musim' => $musim->id]) }}" class="font-bold underline">mengisi manual</a>.
        </div>
    @endunless

    @if ($errors->any())
        <div role="alert" class="mt-6 rounded-xl bg-red-50 px-4 py-3 text-sm font-semibold text-cabai">
            @foreach ($errors->all() as $pesan) <p>{{ $pesan }}</p> @endforeach
            <p class="mt-1 font-normal">Silakan tulis kalimatnya lagi.</p>
        </div>
    @endif

    <div class="mt-8 max-w-2xl"
         x-data="{
             tahap: 'tulis',
             kalimat: '',
             memuat: false,
             menyimpan: false,
             galat: '',
             logId: null,
             entri: [],
             peringatan: [],
             musimId: {{ $musim->id }},
             kategori: @js($kat),
             get total() { return this.entri.reduce((a, e) => a + (Number(e.biaya) || 0), 0); },
             rp(n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); },
             async proses() {
                 this.galat = '';
                 this.memuat = true;
                 const kontrol = new AbortController();
                 const batas = setTimeout(() => kontrol.abort(), 25000);
                 try {
                     const r = await fetch(@js(route('catat.proses')), {
                         method: 'POST',
                         signal: kontrol.signal,
                         headers: {
                             'Content-Type': 'application/json',
                             'Accept': 'application/json',
                             'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                         },
                         body: JSON.stringify({ musim_tanam_id: this.musimId, kalimat: this.kalimat })
                     });
                     const d = await r.json().catch(() => ({}));
                     if (!r.ok) {
                         this.galat = d.pesan
                             || (d.errors ? Object.values(d.errors)[0][0] : null)
                             || (r.status === 429 ? 'Terlalu banyak permintaan. Tunggu sebentar lalu coba lagi.' : 'AI belum bisa dipakai saat ini. Gunakan isi manual.');
                         return;
                     }
                     this.logId = d.log_id;
                     this.entri = d.entri;
                     this.peringatan = d.peringatan;
                     this.tahap = 'periksa';
                 } catch (e) {
                     this.galat = e.name === 'AbortError'
                         ? 'AI terlalu lama menjawab. Coba lagi atau isi manual.'
                         : 'Tidak dapat terhubung. Periksa koneksi internet.';
                 } finally {
                     clearTimeout(batas);
                     this.memuat = false;
                 }
             }
         }">

        <div x-show="tahap === 'tulis'">
            <p class="rounded-xl bg-lembut px-4 py-3 text-sm text-tua">Tulis biaya seperti bercerita. Beberapa biaya sekaligus pisahkan dengan koma.</p>

            <label for="kalimat" class="mt-6 block text-sm font-semibold text-muted">Kalimat catatan</label>
            <textarea id="kalimat" x-model="kalimat" rows="4" maxlength="{{ config('ai.maks_karakter', 500) }}"
                      placeholder="Contoh: tadi beli urea 5 karung 450rb, upah tanam 6 orang 600rb"
                      class="mt-2 block w-full rounded-xl border-garis bg-white px-4 py-3 focus:border-tua focus:ring-tua"></textarea>
            <p class="mt-1 text-right text-xs text-muted"><span x-text="kalimat.length"></span> / {{ config('ai.maks_karakter', 500) }}</p>

            <div class="mt-2 flex flex-wrap gap-2">
                @foreach ($contoh as $c)
                    <button type="button" @click="kalimat = @js($c)" class="rounded-full border border-dashed border-daun px-3 py-1.5 text-sm font-semibold text-tua">{{ $c }}</button>
                @endforeach
            </div>

            <p x-show="galat" x-text="galat" class="mt-6 rounded-xl bg-red-50 px-4 py-3 text-sm font-semibold text-cabai" role="alert"></p>

            <div class="mt-6 flex flex-wrap items-center gap-4">
                <button type="button" @click="proses()" :disabled="memuat || kalimat.trim().length < 3"
                        class="rounded-full bg-tua px-8 py-3 font-bold text-white hover:bg-daun disabled:opacity-50">
                    <span x-show="!memuat">Proses dengan AI</span>
                    <span x-show="memuat">AI sedang membaca catatanmu...</span>
                </button>
                <a href="{{ route('biaya.pilih', ['musim' => $musim->id]) }}" class="font-bold text-langit hover:underline">Atau isi manual</a>
            </div>
        </div>

        <template x-if="tahap === 'periksa'">
            <form method="POST" action="{{ route('catat.simpan') }}" @submit="menyimpan = true">
                @csrf
                <input type="hidden" name="musim_tanam_id" value="{{ $musim->id }}">
                <input type="hidden" name="log_id" :value="logId">

                <p class="rounded-xl bg-lembut px-4 py-3 text-sm text-tua">
                    AI membaca <strong x-text="entri.length"></strong> catatan. Periksa dan ubah jika ada yang keliru.
                    Belum ada yang tersimpan sampai kamu menekan Simpan.
                </p>
                <template x-for="p in peringatan" :key="p">
                    <p class="mt-2 text-sm font-semibold text-cabai" x-text="p"></p>
                </template>

                <div class="mt-5 space-y-4">
                    <template x-for="(e, i) in entri" :key="i">
                        <div class="rounded-2xl border border-garis bg-white p-4">
                            <div class="grid grid-cols-2 gap-3">
                                <div class="col-span-2">
                                    <label class="text-xs font-semibold text-muted">Nama biaya</label>
                                    <input type="text" :name="`entri[${i}][item]`" x-model="e.item" maxlength="100" class="{{ $isi }}">
                                </div>
                                <div>
                                    <label class="text-xs font-semibold text-muted">Jenis</label>
                                    <select :name="`entri[${i}][kategori]`" x-model="e.kategori" class="{{ $isi }}">
                                        <template x-for="(label, kode) in kategori" :key="kode">
                                            <option :value="kode" x-text="label" :selected="kode === e.kategori"></option>
                                        </template>
                                    </select>
                                </div>
                                <div>
                                    <label class="text-xs font-semibold text-muted">Tanggal</label>
                                    <input type="date" :name="`entri[${i}][tanggal]`" x-model="e.tanggal" max="{{ now()->format('Y-m-d') }}" class="{{ $isi }}">
                                </div>
                                <div>
                                    <label class="text-xs font-semibold text-muted">Jumlah</label>
                                    <input type="number" step="any" min="0" :name="`entri[${i}][jumlah]`" x-model="e.jumlah" class="{{ $isi }}">
                                </div>
                                <div>
                                    <label class="text-xs font-semibold text-muted">Satuan</label>
                                    <input type="text" :name="`entri[${i}][satuan]`" x-model="e.satuan" maxlength="30" class="{{ $isi }}">
                                </div>
                                <div class="col-span-2">
                                    <label class="text-xs font-semibold text-muted">Total biaya (Rp)</label>
                                    <input type="number" min="1" :name="`entri[${i}][biaya]`" x-model="e.biaya" class="{{ $isi }}">
                                </div>
                            </div>
                            <p x-show="e.catatan" x-text="e.catatan" class="mt-2 text-sm font-semibold text-cabai"></p>
                            <button type="button" @click="entri.splice(i, 1)" class="mt-3 text-sm font-bold text-cabai hover:underline">Hapus</button>
                        </div>
                    </template>
                </div>

                <p x-show="entri.length === 0" class="mt-5 rounded-xl border border-garis bg-white px-4 py-6 text-center text-muted">
                    Semua catatan dihapus. Tulis kalimat lagi.
                </p>

                <div class="mt-5 flex items-center justify-between rounded-2xl border border-padi bg-white p-4">
                    <span class="font-bold">Total</span>
                    <span class="font-display text-3xl text-tua" x-text="rp(total)"></span>
                </div>

                <div class="mt-6 flex flex-wrap items-center gap-4">
                    <button type="submit" :disabled="menyimpan || entri.length === 0"
                            class="rounded-full bg-padi px-8 py-3 font-bold text-tua hover:brightness-105 disabled:opacity-50">Simpan</button>
                    <button type="button" @click="tahap = 'tulis'" class="font-bold text-muted hover:text-tua">Ubah kalimat</button>
                </div>
            </form>
        </template>
    </div>
</x-app-layout>