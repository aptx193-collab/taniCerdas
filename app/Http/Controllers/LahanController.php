<?php

namespace App\Http\Controllers;

use App\Http\Requests\LahanRequest;
use App\Models\Lahan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;


class LahanController extends Controller
{
    public function index(Request $request): View
    {
        $daftar = $request->user()->lahan()->withCount('musim')->orderBy('nama_lahan')->get();

        return view('lahan.index', compact('daftar'));
    }

    public function create(): View
    {
        return view('lahan.form', ['lahan' => new Lahan(['status' => 'sewa'])]);
    }

    public function store(LahanRequest $request): RedirectResponse
    {
        $request->user()->lahan()->create($request->dataBersih());

        return redirect()->route('lahan.index')->with('sukses', 'Lahan tersimpan.');
    }

    public function edit(Lahan $lahan): View
    {
        Gate::authorize('update', $lahan);

        return view('lahan.form', compact('lahan'));
    }

    public function update(LahanRequest $request, Lahan $lahan): RedirectResponse
    {
        Gate::authorize('update', $lahan);
        $lahan->update($request->dataBersih());

        return redirect()->route('lahan.index')->with('sukses', 'Lahan diperbarui.');
    }

    public function destroy(Lahan $lahan): RedirectResponse
    {
        Gate::authorize('delete', $lahan);
        $lahan->delete();

        return redirect()->route('lahan.index')->with('sukses', 'Lahan dihapus.');
    }
}