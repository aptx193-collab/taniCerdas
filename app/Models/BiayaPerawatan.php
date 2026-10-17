<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BiayaPerawatan extends Model
{
    protected $table = 'biaya_perawatan';

    protected $fillable = [
        'musim_tanam_id', 'tanggal', 'kategori', 'jenis', 'item', 'jumlah', 'satuan',
        'harga_satuan', 'jumlah_orang', 'hari_kerja', 'biaya', 'sumber_input', 'keterangan',
    ];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }

    public function musim(): BelongsTo
    {
        return $this->belongsTo(MusimTanam::class, 'musim_tanam_id');
    }
}