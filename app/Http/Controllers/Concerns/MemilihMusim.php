<?php

namespace App\Http\Controllers\Concerns;

use App\Models\MusimTanam;
use Illuminate\Http\Request;

trait MemilihMusim
{
    /** Musim dari ?musim=, atau musim pilihan awal. Hanya milik pengguna. */
    private function musimDipilih(Request $request): ?MusimTanam
    {
        if ($request->filled('musim')) {
            abort_unless(ctype_digit((string) $request->query('musim')), 404);

            return MusimTanam::milik($request->user()->id)->with('lahan')->findOrFail($request->query('musim'));
        }

        return MusimTanam::aktifUntuk($request->user()->id);
    }
}