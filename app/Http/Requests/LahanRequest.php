<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LahanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_lahan' => ['required', 'string', 'max:100'],
            'luas_m2' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'in:milik,sewa,bagi_hasil'],
            'biaya_sewa' => ['required_if:status,sewa', 'nullable', 'integer', 'min:0'],
            'persen_bagi_hasil' => ['required_if:status,bagi_hasil', 'nullable', 'integer', 'between:1,100'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_lahan.required' => 'Nama lahan wajib diisi.',
            'luas_m2.required' => 'Luas lahan wajib diisi.',
            'luas_m2.min' => 'Luas lahan minimal 1 m².',
            'status.required' => 'Pilih status lahan.',
            'biaya_sewa.required_if' => 'Biaya sewa wajib diisi untuk lahan sewa.',
            'persen_bagi_hasil.required_if' => 'Persentase wajib diisi untuk lahan bagi hasil.',
            'persen_bagi_hasil.between' => 'Persentase harus antara 1 sampai 100.',
        ];
    }

    /** Kosongkan kolom yang tidak relevan dengan status yang dipilih. */
    public function dataBersih(): array
    {
        $data = $this->validated();

        if ($data['status'] !== 'sewa') {
            $data['biaya_sewa'] = null;
        }
        if ($data['status'] !== 'bagi_hasil') {
            $data['persen_bagi_hasil'] = null;
        }

        return $data;
    }
}