<?php

namespace App\Http\Requests;

use App\Models\MusimTanam;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PanenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** Buang baris karung yang kosong. */
    protected function prepareForValidation(): void
    {
        $karung = array_values(array_filter(
            (array) $this->input('karung', []),
            fn ($berat) => $berat !== null && $berat !== ''
        ));

        $this->merge(['karung' => $karung]);
    }

    public function rules(): array
    {
        $post = $this->isMethod('post');
        $idMusim = MusimTanam::milik($this->user()->id)->pluck('id')->all();

        $musim = $post
            ? MusimTanam::milik($this->user()->id)->find($this->input('musim_tanam_id'))
            : $this->route('panen')->musim;

        $tanggal = ['required', 'date', 'before_or_equal:today'];
        if ($musim) {
            $tanggal[] = 'after_or_equal:'.$musim->tanggal_tanam->format('Y-m-d');
        }

        return [
            'musim_tanam_id' => $post ? ['required', Rule::in($idMusim)] : ['prohibited'],
            'tanggal_panen' => $tanggal,
            'harga_per_kg' => ['required', 'integer', 'min:1'],
            'karung' => ['required', 'array', 'min:1', 'max:500'],
            'karung.*' => ['required', 'numeric', 'gt:0', 'max:9999'],
        ];
    }

    public function messages(): array
    {
        return [
            'musim_tanam_id.in' => 'Musim tanam tidak ditemukan.',
            'tanggal_panen.required' => 'Tanggal panen wajib diisi.',
            'tanggal_panen.before_or_equal' => 'Tanggal panen tidak boleh melewati hari ini.',
            'tanggal_panen.after_or_equal' => 'Tanggal panen tidak boleh sebelum tanggal tanam.',
            'harga_per_kg.required' => 'Harga gabah per kg wajib diisi.',
            'harga_per_kg.integer' => 'Harga berupa angka bulat rupiah, tanpa titik.',
            'harga_per_kg.min' => 'Harga harus lebih dari 0.',
            'karung.required' => 'Isi berat minimal satu karung.',
            'karung.max' => 'Maksimal 500 karung untuk satu catatan panen.',
            'karung.*.numeric' => 'Berat karung harus berupa angka.',
            'karung.*.gt' => 'Berat tiap karung harus lebih dari 0.',
            'karung.*.max' => 'Berat satu karung terlalu besar.',
        ];
    }

    public function dataPanen(): array
    {
        return $this->safe()->only(['tanggal_panen', 'harga_per_kg']);
    }

    /** @return array<int, float> */
    public function karung(): array
    {
        return array_map('floatval', $this->validated('karung'));
    }
}