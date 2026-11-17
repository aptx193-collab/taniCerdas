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
        $daftar = MusimTanam::milik($request->user()->id)
            ->with('lahan')
            ->withSum('biayaPerawatan', 'biaya')
            ->withCount(['biayaPerawatan', 'panen'])
            ->latest('tanggal_tanam')
            ->get();

        return view('musim.index', compact('daftar'));
    }

    public function create(Request $request): View|RedirectResponse
    {
        $daftarLahan = $request->user()->lahan()->orderBy('nama_lahan')->get();

        if ($daftarLahan->isEmpty()) {
            return redirect()->route('lahan.create')->with('info', 'Tambahkan lahan dulu sebelum memulai musim tanam.');
        }

        // Lahan yang masih punya musim berjalan: id lahan => nama musim.
        $sibuk = MusimTanam::milik($request->user()->id)->where('status', 'berjalan')->pluck('nama', 'lahan_id');

        if ($daftarLahan->every(fn ($l) => $sibuk->has($l->id))) {
            return redirect()->route('musim-tanam.index')
                ->with('info', 'Semua lahan masih punya musim yang berjalan. Selesaikan musim yang sudah panen, atau tambahkan lahan baru.');
        }

        return view('musim.form', [
            'musim' => new MusimTanam(['tanggal_tanam' => now()]),
            'daftarLahan' => $daftarLahan,
            'lahanInfo' => $daftarLahan->mapWithKeys(fn ($l) => [$l->id => ['status' => $l->status, 'sewa' => $l->biaya_sewa]]),
            'sibuk' => $sibuk,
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

        return view('musim.form', [
            'musim' => $musim->load('lahan'),
            'daftarLahan' => collect(),
            'lahanInfo' => [],
            'sibuk' => collect(),
        ]);
    }

    public function update(MusimTanamRequest $request, MusimTanam $musim): RedirectResponse
    {
        Gate::authorize('update', $musim);
        $musim->update($request->validated());

        return redirect()->route('musim-tanam.index')->with('sukses', 'Musim tanam diperbarui.');
    }

    /** Tandai musim selesai, supaya musim berikutnya di lahan itu bisa dimulai. */
    public function selesai(MusimTanam $musim): RedirectResponse
    {
        Gate::authorize('update', $musim);
        $musim->load('lahan')->update(['status' => 'selesai']);

        return redirect()->route('musim-tanam.index')
            ->with('sukses', $musim->label.' ditandai selesai. Kamu bisa memulai musim baru di lahan ini.');
    }

    public function destroy(MusimTanam $musim): RedirectResponse
    {
        Gate::authorize('delete', $musim);
        $musim->delete();

        return redirect()->route('musim-tanam.index')->with('sukses', 'Musim tanam dihapus.');
    }
}