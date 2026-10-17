<?php

namespace App\Http\Controllers;

use App\Http\Requests\BiayaPerawatanRequest;
use App\Models\BiayaPerawatan;
use App\Models\MusimTanam;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class BiayaPerawatanController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $musim = $this->musimDipilih($request);

        if (! $musim) {
            return $this->belumAdaMusim();
        }

        $kategori = $request->query('kategori');
        $kategori = in_array($kategori, array_keys(config('kategori_biaya')), true) ? $kategori : null;

        $biaya = $musim->biayaPerawatan()
            ->with('musim.lahan')
            ->when($kategori, fn ($q) => $q->where('kategori', $kategori))
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        return view('biaya.index', [
            'musim' => $musim,
            'musimList' => MusimTanam::milik($request->user()->id)->with('lahan')->latest('tanggal_tanam')->get(),
            'biaya' => $biaya,
            'kategori' => $kategori,
            'totalMusim' => (int) $musim->biayaPerawatan()->sum('biaya'),
            'jumlahCatatan' => $musim->biayaPerawatan()->count(),
        ]);
    }

    public function pilih(Request $request): View|RedirectResponse
    {
        $musim = $this->musimDipilih($request);

        return $musim ? view('biaya.pilih', compact('musim')) : $this->belumAdaMusim();
    }

    public function create(Request $request): View|RedirectResponse
    {
        $musim = $this->musimDipilih($request);

        if (! $musim) {
            return $this->belumAdaMusim();
        }

        $kategori = (string) $request->query('kategori');

        if (! array_key_exists($kategori, config('kategori_biaya'))) {
            return redirect()->route('biaya.pilih', ['musim' => $musim->id]);
        }

        if ($kategori === 'sewa_lahan' && $musim->lahan->status !== 'sewa') {
            return redirect()->route('biaya.pilih', ['musim' => $musim->id])
                ->with('sukses', 'Sewa lahan hanya untuk lahan berstatus sewa.');
        }

        return view('biaya.form', [
            'musim' => $musim,
            'kategori' => $kategori,
            'biaya' => new BiayaPerawatan(['tanggal' => now(), 'kategori' => $kategori]),
            'mode' => $this->modeAwal($kategori),
        ]);
    }

    public function store(BiayaPerawatanRequest $request): RedirectResponse
    {
        $musim = MusimTanam::milik($request->user()->id)->findOrFail($request->validated('musim_tanam_id'));

        $musim->biayaPerawatan()->create($request->dataSiapSimpan() + ['sumber_input' => 'manual']);

        return redirect()->route('biaya.index', ['musim' => $musim->id])->with('sukses', 'Biaya tersimpan.');
    }

    public function edit(BiayaPerawatan $biaya): View
    {
        Gate::authorize('update', $biaya);
        $biaya->load('musim.lahan');

        return view('biaya.form', [
            'musim' => $biaya->musim,
            'kategori' => $biaya->kategori,
            'biaya' => $biaya,
            'mode' => $this->modeDari($biaya),
        ]);
    }

    public function update(BiayaPerawatanRequest $request, BiayaPerawatan $biaya): RedirectResponse
    {
        Gate::authorize('update', $biaya);
        $biaya->update($request->dataSiapSimpan());

        return redirect()->route('biaya.index', ['musim' => $biaya->musim_tanam_id])->with('sukses', 'Biaya diperbarui.');
    }

    public function destroy(BiayaPerawatan $biaya): RedirectResponse
    {
        Gate::authorize('delete', $biaya);
        $idMusim = $biaya->musim_tanam_id;
        $biaya->delete();

        return redirect()->route('biaya.index', ['musim' => $idMusim])->with('sukses', 'Biaya dihapus.');
    }

    /** Musim dari ?musim=, atau musim berjalan terbaru bila tidak dipilih. Hanya milik pengguna. */
    private function musimDipilih(Request $request): ?MusimTanam
    {
        $dasar = MusimTanam::milik($request->user()->id)->with('lahan');

        if ($request->filled('musim')) {
            abort_unless(ctype_digit((string) $request->query('musim')), 404);

            return $dasar->findOrFail($request->query('musim'));
        }

        return $dasar->orderByRaw("status = 'berjalan' desc")->latest('tanggal_tanam')->first();
    }

    private function belumAdaMusim(): RedirectResponse
    {
        return redirect()->route('musim-tanam.create')->with('sukses', 'Buat musim tanam dulu sebelum mencatat biaya.');
    }

    private function modeAwal(string $kategori): string
    {
        return match ($kategori) {
            'tenaga_kerja' => 'harian',
            'lainnya', 'sewa_lahan' => 'borongan',
            default => 'satuan',
        };
    }

    private function modeDari(BiayaPerawatan $biaya): string
    {
        return match ($biaya->kategori) {
            'tenaga_kerja' => $biaya->jumlah_orang ? 'harian' : 'borongan',
            'alat_mesin' => $biaya->satuan === 'borongan' ? 'borongan' : 'satuan',
            'lainnya', 'sewa_lahan' => 'borongan',
            default => 'satuan',
        };
    }
}