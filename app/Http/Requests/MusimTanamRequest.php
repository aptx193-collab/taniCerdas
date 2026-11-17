<?php

namespace App\Http\Requests;

use App\Models\Lahan;
use App\Models\MusimTanam;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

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

    /** Satu lahan hanya boleh punya satu musim yang berjalan. */
    public function after(): array
    {
        return [function (Validator $validator) {
            if ($validator->errors()->hasAny(['lahan_id', 'status'])) {
                return;
            }

            $ubah = ! $this->isMethod('post');
            $musimIni = $ubah ? $this->route('musim') : null;
            $lahanId = $ubah ? $musimIni->lahan_id : (int) $this->input('lahan_id');
            $status = $ubah ? $this->input('status', $musimIni->status) : 'berjalan';

            if ($status !== 'berjalan') {
                return;
            }

            $lain = MusimTanam::where('lahan_id', $lahanId)
                ->where('status', 'berjalan')
                ->when($musimIni, fn ($q) => $q->where('id', '!=', $musimIni->id))
                ->first();

            if ($lain) {
                $namaLahan = Lahan::find($lahanId)?->nama_lahan;
                $validator->errors()->add(
                    $ubah ? 'status' : 'lahan_id',
                    "{$namaLahan} masih punya musim yang berjalan ({$lain->nama_tahun}). Selesaikan musim itu dulu."
                );
            }
        }];
    }
}