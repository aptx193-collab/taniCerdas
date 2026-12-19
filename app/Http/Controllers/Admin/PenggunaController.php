<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PenggunaController extends Controller
{
    public function index(Request $request): View
    {
        $cari = mb_substr(trim((string) $request->query('cari', '')), 0, 50);

        $daftar = User::query()
            ->when($cari !== '', fn ($q) => $q->where(fn ($w) => $w->whereLike('name', "%{$cari}%")->orWhereLike('email', "%{$cari}%")))
            ->withCount(['lahan', 'musim', 'aiLogs'])
            ->orderByRaw("role = 'admin' desc")
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.pengguna', compact('daftar', 'cari'));
    }
}