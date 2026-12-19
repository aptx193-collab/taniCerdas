<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AiLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LogAiController extends Controller
{
    public function index(Request $request): View
    {
        $status = in_array($request->query('status'), ['berhasil', 'gagal'], true) ? $request->query('status') : null;

        $daftar = AiLog::with('user:id,name,email')
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.log-ai', compact('daftar', 'status'));
    }
}