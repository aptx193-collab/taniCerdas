<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\MemilihMusim;
use App\Http\Requests\PanenRequest;
use App\Models\MusimTanam;
use App\Models\Panen;
use App\Services\RingkasanKeuangan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PanenController extends Controller
{
    use MemilihMusim;

    public function index(Request $request, RingkasanKeuangan $keuangan): View|RedirectResponse
    {
        $musim = $this->musimDipilih($request);

        if (! $musim) {
            return $this->belumAdaMusim();
        }

        $daftar = $musim->panen()
            ->withCount('detail')
            ->withSum('detail', 'berat_kg')
            ->orderByDesc('tanggal_panen')
            ->orderByDesc('id')
            ->get();

        return view('panen.index', [
            'musim' => $musim,
            'musimList' => MusimTanam::milik($request->user()->id)->with('lahan')->latest('tanggal_tanam')->get(),
            'daftar' => $daftar,
            'ringkasan' => $keuangan->hitung($musim),
            'jumlahKarung' => (int) $daftar->sum('detail_count'),
        ]);
    }

    public function create(Request $request): View|RedirectResponse
    {
        $musim = $this->musimDipilih($request);

        if (! $musim) {
            return $this->belumAdaMusim();
        }

        return view('panen.form', [
            'musim' => $musim,
            'panen' => new Panen([
                'tanggal_panen' => now(),
                'harga_per_kg' => $musim->panen()->latest('id')->value('harga_per_kg'),
            ]),
            'karungAwal' => ['', '', '', ''],
        ]);
    }

    public function store(PanenRequest $request): RedirectResponse
    {
        $musim = MusimTanam::milik($request->user()->id)->findOrFail($request->validated('musim_tanam_id'));

        Panen::buatUntuk($musim, $request->dataPanen(), $request->karung());

        return redirect()->route('panen.index', ['musim' => $musim->id])->with('sukses', 'Panen tersimpan.');
    }

    public function edit(Panen $panen): View
    {
        Gate::authorize('update', $panen);
        $panen->load('musim.lahan', 'detail');

        return view('panen.form', [
            'musim' => $panen->musim,
            'panen' => $panen,
            'karungAwal' => $panen->detail->pluck('berat_kg')->map(fn ($berat) => (float) $berat)->all(),
        ]);
    }

    public function update(PanenRequest $request, Panen $panen): RedirectResponse
    {
        Gate::authorize('update', $panen);
        $panen->perbarui($request->dataPanen(), $request->karung());

        return redirect()->route('panen.index', ['musim' => $panen->musim_tanam_id])->with('sukses', 'Panen diperbarui.');
    }

    public function destroy(Panen $panen): RedirectResponse
    {
        Gate::authorize('delete', $panen);
        $idMusim = $panen->musim_tanam_id;
        $panen->delete();

        return redirect()->route('panen.index', ['musim' => $idMusim])->with('sukses', 'Panen dihapus.');
    }

    private function belumAdaMusim(): RedirectResponse
    {
        return redirect()->route('musim-tanam.create')->with('info', 'Mulai musim tanam dulu sebelum mencatat panen.');
    }
}