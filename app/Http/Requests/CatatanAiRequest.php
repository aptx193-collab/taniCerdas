<?php

namespace App\Http\Requests;

use App\Models\MusimTanam;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class CatatanAiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $idMusim = MusimTanam::milik($this->user()->id)->pluck('id')->all();
        $dasar = ['musim_tanam_id' => ['required', Rule::in($idMusim)]];

        if ($this->routeIs('catat.proses')) {
            return $dasar + ['kalimat' => ['required', 'string', 'min:3', 'max:'.config('ai.maks_karakter', 500)]];
        }

        return $dasar + [
            'log_id' => ['required', 'integer'],
            'entri' => ['required', 'array', 'min:1', 'max:'.config('ai.maks_entri', 10)],
            'entri.*.kategori' => ['required', Rule::in(array_keys(config('kategori_biaya')))],
            'entri.*.item' => ['required', 'string', 'max:100'],
            'entri.*.jumlah' => ['required', 'numeric', 'gt:0', 'max:1000000'],
            'entri.*.satuan' => ['nullable', 'string', 'max:30'],
            'entri.*.biaya' => ['required', 'integer', 'min:1', 'max:1000000000'],
            'entri.*.tanggal' => ['required', 'date', 'before_or_equal:today'],
        ];
    }

    public function messages(): array
    {
        return [
            'musim_tanam_id.in' => 'Musim tanam tidak ditemukan.',
            'kalimat.required' => 'Tulis dulu satu kalimat.',
            'kalimat.min' => 'Kalimatnya terlalu pendek.',
            'kalimat.max' => 'Kalimat maksimal '.config('ai.maks_karakter', 500).' karakter. Pecah menjadi beberapa kali catat.',
            'entri.required' => 'Tidak ada biaya untuk disimpan.',
            'entri.*.item.required' => 'Nama biaya tidak boleh kosong.',
            'entri.*.jumlah.gt' => 'Jumlah harus lebih dari 0.',
            'entri.*.biaya.integer' => 'Biaya berupa angka bulat rupiah, tanpa titik.',
            'entri.*.biaya.min' => 'Biaya harus lebih dari 0.',
            'entri.*.tanggal.before_or_equal' => 'Tanggal tidak boleh melewati hari ini.',
        ];
    }

    /** Sewa lahan hanya boleh untuk lahan berstatus sewa. */
    public function after(): array
    {
        return [function (Validator $validator) {
            if (! $this->routeIs('catat.simpan') || $validator->errors()->has('musim_tanam_id')) {
                return;
            }

            $musim = MusimTanam::with('lahan')->find($this->input('musim_tanam_id'));
            $adaSewa = collect((array) $this->input('entri'))->contains(fn ($e) => ($e['kategori'] ?? null) === 'sewa_lahan');

            if ($musim && $adaSewa && $musim->lahan->status !== 'sewa') {
                $validator->errors()->add('entri', 'Kategori sewa lahan hanya untuk lahan berstatus sewa.');
            }
        }];
    }
}