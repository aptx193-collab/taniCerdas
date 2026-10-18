<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Panen extends Model
{
    protected $table = 'panen';

    protected $fillable = ['musim_tanam_id', 'tanggal_panen', 'harga_per_kg'];

    protected function casts(): array
    {
        return ['tanggal_panen' => 'date'];
    }

    public function musim(): BelongsTo
    {
        return $this->belongsTo(MusimTanam::class, 'musim_tanam_id');
    }

    public function detail(): HasMany
    {
        return $this->hasMany(PanenDetail::class);
    }

    /** Simpan panen beserta berat tiap karung dalam satu transaksi. */
    public static function buatUntuk(MusimTanam $musim, array $data, array $karung): self
    {
        return DB::transaction(function () use ($musim, $data, $karung) {
            $panen = $musim->panen()->create($data);
            $panen->detail()->createMany(array_map(fn ($berat) => ['berat_kg' => $berat], $karung));

            return $panen;
        });
    }

    public function perbarui(array $data, array $karung): void
    {
        DB::transaction(function () use ($data, $karung) {
            $this->update($data);
            $this->detail()->delete();
            $this->detail()->createMany(array_map(fn ($berat) => ['berat_kg' => $berat], $karung));
        });
    }
}