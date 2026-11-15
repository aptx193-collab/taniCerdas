<?php

namespace App\Http\Controllers;

use App\Http\Requests\CatatanAiRequest;
use App\Models\AiLog;
use App\Models\MusimTanam;
use App\Services\AiGagal;
use App\Services\AiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CatatanAiController extends Controller
{
    /**
     * Pintu Catat. Satu musim berjalan: langsung. Lebih dari satu: tanya dulu. Tidak ada tebakan.
     */
    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if (! $user->lahan()->exists()) {
            return redirect()->route('lahan.create')->with('info', 'Tambahkan lahan dulu sebelum mencatat biaya.');
        }

        $berjalan = MusimTanam::milik($user->id)->where('status', 'berjalan')->with('lahan')->latest('tanggal_tanam')->get();

        if ($request->boolean('pilih') && $berjalan->count() > 1) {
            return view('catat.pilih-musim', ['daftar' => $berjalan]);
        }

        if ($request->filled('musim')) {
            abort_unless(ctype_digit((string) $request->query('musim')), 404);
            $musim = MusimTanam::milik($user->id)->with('lahan')->findOrFail($request->query('musim'));
        } elseif ($berjalan->isEmpty()) {
            return redirect()->route('musim-tanam.create')->with('info', 'Mulai musim tanam dulu sebelum mencatat biaya.');
        } elseif ($berjalan->count() > 1) {
            return view('catat.pilih-musim', ['daftar' => $berjalan]);
        } else {
            $musim = $berjalan->first();
        }

        return view('catat.index', [
            'musim' => $musim,
            'jumlahBerjalan' => $berjalan->count(),
            'apiSiap' => (bool) config('ai.api_key'),
        ]);
    }

    /** Ubah kalimat menjadi pratinjau. Belum menyimpan biaya apa pun. */
    public function proses(CatatanAiRequest $request, AiService $ai): JsonResponse
    {
        $musim = MusimTanam::milik($request->user()->id)->with('lahan')->findOrFail($request->validated('musim_tanam_id'));
        $kalimat = $request->validated('kalimat');
        $mulai = hrtime(true);

        try {
            $hasil = $ai->parseBiaya($kalimat, $musim);
        } catch (AiGagal $e) {
            AiLog::create([
                'user_id' => $request->user()->id,
                'musim_tanam_id' => $musim->id,
                'input_teks' => $kalimat,
                'status' => 'gagal',
                'pesan_error' => mb_substr($e->detail ?: $e->getMessage(), 0, 255),
                'waktu_respon_ms' => $this->ms($mulai),
            ]);

            return response()->json(['pesan' => $e->getMessage()], 503);
        }

        $log = AiLog::create([
            'user_id' => $request->user()->id,
            'musim_tanam_id' => $musim->id,
            'input_teks' => $kalimat,
            'output_json' => ['entri' => $hasil['entri']],
            'status' => 'berhasil',
            'waktu_respon_ms' => $this->ms($mulai),
        ]);

        return response()->json(['log_id' => $log->id, 'entri' => $hasil['entri'], 'peringatan' => $hasil['peringatan']]);
    }

    /** Simpan pratinjau yang sudah diperiksa petani. */
    public function simpan(CatatanAiRequest $request): RedirectResponse
    {
        $user = $request->user();
        $musim = MusimTanam::milik($user->id)->with('lahan')->findOrFail($request->validated('musim_tanam_id'));
        $log = AiLog::where('user_id', $user->id)->findOrFail($request->validated('log_id'));
        $entri = $request->validated('entri');

        if ($log->disimpan_pada) {
            return redirect()->route('biaya.index', ['musim' => $musim->id])->with('info', 'Catatan ini sudah disimpan sebelumnya.');
        }

        DB::transaction(function () use ($entri, $musim, $log) {
            foreach ($entri as $e) {
                $jumlah = (float) $e['jumlah'];
                $satuan = ($e['satuan'] ?? null) ?: null;

                $musim->biayaPerawatan()->create([
                    'tanggal' => $e['tanggal'],
                    'kategori' => $e['kategori'],
                    'item' => $e['item'],
                    'jumlah' => $jumlah,
                    'satuan' => $satuan,
                    'harga_satuan' => (int) round($e['biaya'] / $jumlah),
                    'jumlah_orang' => $e['kategori'] === 'tenaga_kerja' && $satuan === 'orang' ? (int) round($jumlah) : null,
                    'biaya' => (int) $e['biaya'],
                    'sumber_input' => 'ai',
                ]);
            }

            $log->update([
                'dikoreksi' => $this->berubah($log->output_json['entri'] ?? [], $entri),
                'disimpan_pada' => now(),
            ]);
        });

        return redirect()->route('biaya.index', ['musim' => $musim->id])
            ->with('sukses', count($entri).' biaya tersimpan dari kalimat.');
    }

    private function ms(int $mulai): int
    {
        return (int) round((hrtime(true) - $mulai) / 1_000_000);
    }

    /** Apakah petani mengubah atau menghapus sesuatu dari hasil AI? */
    private function berubah(array $asli, array $kirim): bool
    {
        $rapikan = fn (array $daftar) => array_map(fn ($e) => [
            (string) $e['kategori'], (string) $e['item'], round((float) $e['jumlah'], 2),
            (string) ($e['satuan'] ?? ''), (int) $e['biaya'], (string) $e['tanggal'],
        ], array_values($daftar));

        return json_encode($rapikan($asli)) !== json_encode($rapikan($kirim));
    }
}