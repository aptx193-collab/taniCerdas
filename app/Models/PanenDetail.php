<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PanenDetail extends Model
{
    protected $table = 'panen_detail';

    protected $fillable = ['panen_id', 'berat_kg'];

    protected function casts(): array
    {
        return ['berat_kg' => 'float'];
    }

    public function panen(): BelongsTo
    {
        return $this->belongsTo(Panen::class);
    }
}