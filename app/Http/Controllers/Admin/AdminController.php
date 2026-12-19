<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AiLog;
use App\Models\User;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        $total = AiLog::count();
        $berhasil = AiLog::where('status', 'berhasil')->count();
        $disimpan = AiLog::whereNotNull('disimpan_pada')->count();
        $dikoreksi = AiLog::whereNotNull('disimpan_pada')->where('dikoreksi', true)->count();
        $rataMs = AiLog::where('status', 'berhasil')->whereNotNull('waktu_respon_ms')->avg('waktu_respon_ms');

        return view('admin.index', [
            'jumlahPetani' => User::where('role', 'petani')->count(),
            'jumlahAdmin' => User::where('role', 'admin')->count(),
            'baru7Hari' => User::where('role', 'petani')->where('created_at', '>=', now()->subDays(7))->count(),
            'totalAi' => $total,
            'berhasil' => $berhasil,
            'gagal' => $total - $berhasil,
            'penggunaAi' => AiLog::distinct()->count('user_id'),
            'disimpan' => $disimpan,
            'persenBerhasil' => $total > 0 ? (int) round($berhasil / $total * 100) : null,
            'persenDikoreksi' => $disimpan > 0 ? (int) round($dikoreksi / $disimpan * 100) : null,
            'rataDetik' => $rataMs !== null ? round($rataMs / 1000, 1) : null,
            'terbaru' => AiLog::with('user:id,name,email')->latest()->limit(5)->get(),
        ]);
    }
}