<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\MemilihMusim;
use App\Models\MusimTanam;
use App\Services\RingkasanKeuangan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LaporanController extends Controller
{
    use MemilihMusim;

    public function index(Request $request, RingkasanKeuangan $keuangan): View|RedirectResponse
    {
        $musim = $this->musimDipilih($request);

        if (! $musim) {
            return $request->user()->lahan()->exists()
                ? redirect()->route('musim-tanam.create')->with('info', 'Mulai musim tanam dulu agar ada yang dilaporkan.')
                : redirect()->route('lahan.create')->with('info', 'Tambahkan lahan dulu agar ada yang dilaporkan.');
        }

        return view('laporan.index', [
            'musim' => $musim,
            'musimList' => MusimTanam::milik($request->user()->id)->with('lahan')->latest('tanggal_tanam')->get(),
            'ringkasan' => $keuangan->hitung($musim),
            'jumlahCatatan' => $musim->biayaPerawatan()->count(),
            'jumlahPanen' => $musim->panen()->count(),
        ]);
    }
}