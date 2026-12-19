<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiLog extends Model
{
    protected $fillable = [
        'user_id', 'musim_tanam_id', 'input_teks', 'output_json', 'status',
        'pesan_error', 'waktu_respon_ms', 'dikoreksi', 'disimpan_pada',
    ];

    protected function casts(): array
    {
        return ['output_json' => 'array', 'dikoreksi' => 'boolean', 'disimpan_pada' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Jenis galat tanpa isi balasan AI, supaya halaman admin tidak membuka
     * kalimat atau biaya milik petani.
     */
    public function jenisGalat(): ?string
    {
        if ($this->status !== 'gagal') {
            return null;
        }

        $pesan = (string) $this->pesan_error;

        if (preg_match('/^HTTP (\d{3})/', $pesan, $m)) {
            return 'Ditolak penyedia AI (HTTP '.$m[1].')';
        }

        return match (true) {
            str_starts_with($pesan, 'Koneksi gagal') => 'Tidak dapat terhubung ke penyedia AI',
            str_starts_with($pesan, 'Bukan JSON') => 'Balasan AI tidak terbaca',
            str_starts_with($pesan, 'AI_API_KEY') => 'Kunci API belum diatur',
            str_starts_with($pesan, 'Tidak ada entri') => 'Tidak ada biaya yang terbaca',
            default => 'Gagal (sebab lain)',
        };
    }
}