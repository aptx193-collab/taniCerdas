<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MusimTanamRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'lahan_id' => $this->isMethod('post')
                ? ['required', Rule::exists('lahan', 'id')->where('user_id', $this->user()->id)]
                : ['prohibited'],
            'nama' => ['required', 'string', 'max:30'],
            'jenis_padi' => ['required', 'string', 'max:50'],
            'tanggal_tanam' => ['required', 'date'],
            'status' => ['sometimes', 'in:berjalan,selesai'],
        ];
    }

    public function messages(): array
    {
        return [
            'lahan_id.required' => 'Pilih lahan terlebih dahulu.',
            'lahan_id.exists' => 'Lahan tidak ditemukan.',
            'nama.required' => 'Nama musim wajib diisi, misalnya MT 1.',
            'jenis_padi.required' => 'Jenis padi wajib diisi.',
            'tanggal_tanam.required' => 'Tanggal tanam wajib diisi.',
            'tanggal_tanam.date' => 'Format tanggal tidak valid.',
        ];
    }
}