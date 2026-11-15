<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Casts\Attribute;

class MusimTanam extends Model
{
    protected $table = 'musim_tanam';

    protected $fillable = ['lahan_id', 'nama', 'jenis_padi', 'tanggal_tanam', 'status'];

    protected function casts(): array
    {
        return ['tanggal_tanam' => 'date'];
    }

    public function lahan(): BelongsTo
    {
        return $this->belongsTo(Lahan::class);
    }

    public function biayaPerawatan(): HasMany
    {
        return $this->hasMany(BiayaPerawatan::class);
    }
    public function scopeMilik($query, int $userId)
    {
    return $query->whereHas('lahan', fn ($q) => $q->where('user_id', $userId));
    }

    /** Buat musim tanam. Untuk lahan sewa, biaya sewa ikut tercatat otomatis. */
    public static function buatUntuk(Lahan $lahan, array $data): self
    {
        return DB::transaction(function () use ($lahan, $data) {
            $musim = $lahan->musim()->create($data);

            if ($lahan->status === 'sewa') {
                $musim->biayaPerawatan()->create([
                    'tanggal' => $musim->tanggal_tanam,
                    'kategori' => 'sewa_lahan',
                    'item' => 'Sewa lahan',
                    'jumlah' => 1,
                    'satuan' => 'musim',
                    'harga_satuan' => $lahan->biaya_sewa,
                    'biaya' => $lahan->biaya_sewa,
                    'sumber_input' => 'otomatis',
                    'keterangan' => 'Otomatis dari data lahan',
                ]);
            }

            return $musim;
        });
    }
    /** Musim pilihan awal: yang masih berjalan, lalu yang paling baru. */
    public static function aktifUntuk(int $userId): ?self
    {
        return static::milik($userId)
            ->with('lahan')
            ->orderByRaw("status = 'berjalan' desc")
            ->latest('tanggal_tanam')
            ->first();
    }

    public function panen(): HasMany
    {
        return $this->hasMany(Panen::class);
    }
    /** Contoh: "MT 1 · 2026" */
    protected function namaTahun(): Attribute
    {
        return Attribute::get(fn () => $this->nama.' · '.$this->tanggal_tanam->format('Y'));
    }

    /** Contoh: "Sawah Kulon, MT 1 · 2026". Pastikan relasi lahan sudah dimuat. */
    protected function label(): Attribute
    {
        return Attribute::get(fn () => $this->lahan->nama_lahan.', '.$this->nama_tahun);
    }
}