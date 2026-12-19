<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\MemilihMusim;
use App\Models\MusimTanam;
use App\Services\RingkasanKeuangan;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class DashboardController extends Controller
{
    use MemilihMusim;

   public function __invoke(Request $request, RingkasanKeuangan $keuangan): View|RedirectResponse
    {
        $user = $request->user();
        if ($user->adalahAdmin()) {
        return redirect()->route('admin.index');
        }
        $musim = $this->musimDipilih($request);

        return view('dashboard', [
            'musim' => $musim,
            'musimList' => MusimTanam::milik($user->id)->with('lahan')->latest('tanggal_tanam')->get(),
            'adaBerjalan' => MusimTanam::milik($user->id)->where('status', 'berjalan')->exists(),
            'ringkasan' => $musim ? $keuangan->hitung($musim) : null,
            'jumlahLahan' => $user->lahan()->count(),
            'jumlahMusim' => MusimTanam::milik($user->id)->count(),
            'jumlahCatatan' => $musim ? $musim->biayaPerawatan()->count() : 0,
            'catatanSendiri' => $musim ? $musim->biayaPerawatan()->where('sumber_input', '!=', 'otomatis')->count() : 0,
            'terbaru' => $musim
                ? $musim->biayaPerawatan()->orderByDesc('tanggal')->orderByDesc('id')->limit(5)->get()
                : collect(),
        ]);
    }
}