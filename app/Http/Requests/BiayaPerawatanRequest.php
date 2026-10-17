<?php

namespace App\Http\Requests;

use App\Models\MusimTanam;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class BiayaPerawatanRequest extends FormRequest
{
    private const PER_SATUAN = ['benih', 'pupuk', 'obat', 'pengairan'];

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // Saat ubah data, jenis biaya tidak boleh berganti.
        if (! $this->isMethod('post')) {
            $this->merge(['kategori' => $this->route('biaya')->kategori]);
        }

        // Nama item otomatis dari jenis bila dikosongkan (mis. "Upah tanam").
        $item = trim((string) $this->input('item'));
        if ($item === '') {
            $jenis = trim((string) $this->input('jenis'));
            $item = $this->input('kategori') === 'tenaga_kerja' && $jenis !== '' ? 'Upah '.mb_strtolower($jenis) : $jenis;
        }
        $this->merge(['item' => $item]);
    }

    private function harian(): bool
    {
        return $this->input('kategori') === 'tenaga_kerja' && $this->input('mode') === 'harian';
    }

    private function perSatuan(): bool
    {
        return in_array($this->input('kategori'), self::PER_SATUAN, true)
            || ($this->input('kategori') === 'alat_mesin' && $this->input('mode') === 'satuan');
    }

    public function rules(): array
    {
        $kategori = $this->input('kategori');
        $harian = $this->harian();
        $satuan = $this->perSatuan();
        $langsung = ! $harian && ! $satuan;
        $butuhMode = in_array($kategori, ['tenaga_kerja', 'alat_mesin'], true);
        $idMusim = MusimTanam::milik($this->user()->id)->pluck('id')->all();

        return [
            'musim_tanam_id' => $this->isMethod('post') ? ['required', Rule::in($idMusim)] : ['prohibited'],
            'kategori' => ['required', Rule::in(array_keys(config('kategori_biaya')))],
            'mode' => [$butuhMode ? 'required' : 'nullable', Rule::in($kategori === 'tenaga_kerja' ? ['harian', 'borongan'] : ['satuan', 'borongan'])],
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'jenis' => ['nullable', 'string', 'max:60'],
            'item' => ['required', 'string', 'max:100'],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'jumlah' => [$satuan ? 'required' : 'nullable', 'numeric', 'gt:0'],
            'satuan' => [$satuan ? 'required' : 'nullable', 'string', 'max:30'],
            'harga_satuan' => [$satuan || $harian ? 'required' : 'nullable', 'integer', 'min:0'],
            'jumlah_orang' => [$harian ? 'required' : 'nullable', 'integer', 'min:1', 'max:1000'],
            'hari_kerja' => [$harian ? 'required' : 'nullable', 'integer', 'min:1', 'max:365'],
            'biaya' => [$langsung ? 'required' : 'nullable', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'musim_tanam_id.in' => 'Musim tanam tidak ditemukan.',
            'kategori.in' => 'Jenis biaya tidak dikenal.',
            'mode.required' => 'Pilih cara hitung terlebih dahulu.',
            'tanggal.required' => 'Tanggal wajib diisi.',
            'tanggal.before_or_equal' => 'Tanggal tidak boleh melewati hari ini.',
            'item.required' => 'Nama biaya wajib diisi.',
            'jumlah.required' => 'Jumlah wajib diisi.',
            'jumlah.gt' => 'Jumlah harus lebih dari 0.',
            'satuan.required' => 'Satuan wajib diisi.',
            'harga_satuan.required' => 'Harga satuan wajib diisi.',
            'harga_satuan.integer' => 'Harga satuan berupa angka bulat rupiah, tanpa titik.',
            'jumlah_orang.required' => 'Jumlah orang wajib diisi.',
            'hari_kerja.required' => 'Jumlah hari wajib diisi.',
            'biaya.required' => 'Total biaya wajib diisi.',
            'biaya.integer' => 'Total biaya berupa angka bulat rupiah, tanpa titik.',
        ];
    }

    /** Sewa lahan hanya boleh untuk lahan berstatus sewa. */
    public function after(): array
    {
        return [function (Validator $validator) {
            if ($this->input('kategori') !== 'sewa_lahan' || $validator->errors()->has('musim_tanam_id')) {
                return;
            }

            $musim = $this->isMethod('post')
                ? MusimTanam::with('lahan')->find($this->input('musim_tanam_id'))
                : $this->route('biaya')->musim;

            if ($musim && $musim->lahan->status !== 'sewa') {
                $validator->errors()->add('kategori', 'Kategori sewa lahan hanya untuk lahan berstatus sewa.');
            }
        }];
    }

    /** Susun kolom yang akan disimpan. Total dihitung di sini, bukan dipercaya dari browser. */
    public function dataSiapSimpan(): array
    {
        $d = $this->validated();
        $kategori = $d['kategori'];

        $data = [
            'tanggal' => $d['tanggal'],
            'kategori' => $kategori,
            'jenis' => $d['jenis'] ?? null,
            'item' => $d['item'],
            'keterangan' => $d['keterangan'] ?? null,
            'jumlah' => 1,
            'satuan' => null,
            'harga_satuan' => null,
            'jumlah_orang' => null,
            'hari_kerja' => null,
        ];

        if ($this->harian()) {
            $data['jumlah'] = $d['jumlah_orang'];
            $data['satuan'] = 'orang';
            $data['jumlah_orang'] = $d['jumlah_orang'];
            $data['hari_kerja'] = $d['hari_kerja'];
            $data['harga_satuan'] = $d['harga_satuan'];
            $data['biaya'] = $d['jumlah_orang'] * $d['hari_kerja'] * $d['harga_satuan'];
        } elseif ($this->perSatuan()) {
            $data['jumlah'] = $d['jumlah'];
            $data['satuan'] = $d['satuan'];
            $data['harga_satuan'] = $d['harga_satuan'];
            $data['biaya'] = (int) round($d['jumlah'] * $d['harga_satuan']);
        } else {
            $data['satuan'] = match ($kategori) {
                'sewa_lahan' => 'musim',
                'lainnya' => null,
                default => 'borongan',
            };
            $data['harga_satuan'] = $d['biaya'];
            $data['biaya'] = $d['biaya'];
        }

        return $data;
    }
}