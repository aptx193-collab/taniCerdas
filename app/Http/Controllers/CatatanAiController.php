<?php

namespace App\Http\Controllers;

use App\Models\MusimTanam;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CatatanAiController extends Controller
{
    /** Satu pintu harian: bawa petani ke langkah yang tepat. Hari 6 diganti layar "catat dengan kalimat". */
    public function index(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (! $user->lahan()->exists()) {
            return redirect()->route('lahan.create')->with('info', 'Tambahkan lahan dulu sebelum mencatat biaya.');
        }

        $musim = MusimTanam::milik($user->id)->where('status', 'berjalan')->latest('tanggal_tanam')->first();

        if (! $musim) {
            return redirect()->route('musim-tanam.create')->with('info', 'Mulai musim tanam dulu sebelum mencatat biaya.');
        }

        return redirect()->route('biaya.pilih', ['musim' => $musim->id]);
    }
}