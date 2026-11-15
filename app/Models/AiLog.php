<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
}