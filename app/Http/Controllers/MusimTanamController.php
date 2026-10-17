<?php

namespace App\Http\Controllers;

use App\Http\Requests\MusimTanamRequest;
use App\Models\MusimTanam;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class MusimTanamController extends Controller
{
    public function index(Request $request): View
    {
        $daftar = MusimTanam::whereHas('lahan', fn ($q) => $q->where('user_id', $request->user()->id))
            ->with('lahan')
            ->withSum('biayaPerawatan', 'biaya')
            ->latest('tanggal_tanam')
            ->get();

        return view('musim.index', compact('daftar'));
    }

    public function create(Request $request): View|RedirectResponse
    {
        $daftarLahan = $request->user()->lahan()->orderBy('nama_lahan')->get();

        if ($daftarLahan->isEmpty()) {
            return redirect()->route('lahan.create')->with('sukses', 'Tambahkan lahan dulu sebelum membuat musim tanam.');
        }

        $lahanInfo = $daftarLahan->mapWithKeys(fn ($l) => [$l->id => ['status' => $l->status, 'sewa' => $l->biaya_sewa]]);

        return view('musim.form', [
            'musim' => new MusimTanam(['tanggal_tanam' => now()]),
            'daftarLahan' => $daftarLahan,
            'lahanInfo' => $lahanInfo,
        ]);
    }

    public function store(MusimTanamRequest $request): RedirectResponse
    {
        $lahan = $request->user()->lahan()->findOrFail($request->validated('lahan_id'));

        MusimTanam::buatUntuk($lahan, $request->safe()->except('lahan_id'));

        return redirect()->route('musim-tanam.index')->with('sukses', 'Musim tanam tersimpan.');
    }

    public function edit(MusimTanam $musim): View
    {
        Gate::authorize('update', $musim);

        return view('musim.form', ['musim' => $musim->load('lahan'), 'daftarLahan' => collect(), 'lahanInfo' => []]);
    }

    public function update(MusimTanamRequest $request, MusimTanam $musim): RedirectResponse
    {
        Gate::authorize('update', $musim);
        $musim->update($request->validated());

        return redirect()->route('musim-tanam.index')->with('sukses', 'Musim tanam diperbarui.');
    }

    public function destroy(MusimTanam $musim): RedirectResponse
    {
        Gate::authorize('delete', $musim);
        $musim->delete();

        return redirect()->route('musim-tanam.index')->with('sukses', 'Musim tanam dihapus.');
    }
}