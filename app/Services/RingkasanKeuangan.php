<?php

namespace App\Services;

use App\Models\MusimTanam;

class RingkasanKeuangan
{
    /** Ambil angka satu musim dari database, lalu hitung. */
    public function hitung(MusimTanam $musim): array
    {
        $musim->loadMissing('lahan');

        $panen = $musim->panen()->with('detail')->get()->map(fn ($p) => [
            'berat_kg' => (float) $p->detail->sum('berat_kg'),
            'harga_per_kg' => (int) $p->harga_per_kg,
        ])->all();

        $perKategori = $musim->biayaPerawatan()
            ->selectRaw('kategori, sum(biaya) as total')
            ->groupBy('kategori')
            ->pluck('total', 'kategori')
            ->map(fn ($nilai) => (int) $nilai)
            ->all();

        $persen = $musim->lahan->status === 'bagi_hasil' ? (int) $musim->lahan->persen_bagi_hasil : 0;

        return self::dariAngka($panen, $persen, $perKategori);
    }

    /**
     * Rumus murni, tanpa database, supaya mudah diuji.
     *
     * @param  array<int, array{berat_kg: float, harga_per_kg: int}>  $panen
     * @param  array<string, int>  $perKategori  total biaya per kategori
     */
    public static function dariAngka(array $panen, int $persenBagiHasil, array $perKategori): array
    {
        $totalBerat = 0.0;
        $kotor = 0.0;

        foreach ($panen as $p) {
            $totalBerat += $p['berat_kg'];
            $kotor += $p['berat_kg'] * $p['harga_per_kg'];
        }

        $kotor = (int) round($kotor);
        $bagianPemilik = (int) round($kotor * $persenBagiHasil / 100);
        $pendapatanPetani = $kotor - $bagianPemilik;
        $totalBiaya = (int) array_sum($perKategori);
        $untung = $pendapatanPetani - $totalBiaya;

        return [
            'sudah_panen' => $totalBerat > 0,
            'total_berat_kg' => round($totalBerat, 2),
            'pendapatan_kotor' => $kotor,
            'bagian_pemilik' => $bagianPemilik,
            'pendapatan_petani' => $pendapatanPetani,
            'total_biaya' => $totalBiaya,
            'untung_bersih' => $untung,
            'margin_persen' => $pendapatanPetani > 0 ? (int) round($untung / $pendapatanPetani * 100) : null,
            'biaya_per_kg' => $totalBerat > 0 ? (int) round($totalBiaya / $totalBerat) : null,
            'per_kategori' => $perKategori,
        ];
    }
}