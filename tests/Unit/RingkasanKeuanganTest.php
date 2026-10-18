<?php

namespace Tests\Unit;

use App\Services\RingkasanKeuangan;
use PHPUnit\Framework\TestCase;

class RingkasanKeuanganTest extends TestCase
{
    public function test_data_demo_lahan_sewa(): void
    {
        $biaya = ['tenaga_kerja' => 1600000, 'sewa_lahan' => 1500000, 'pupuk' => 1010000, 'alat_mesin' => 450000,
                  'benih' => 375000, 'obat' => 180000, 'lainnya' => 150000, 'pengairan' => 120000];

        $r = RingkasanKeuangan::dariAngka([
            ['berat_kg' => 1800, 'harga_per_kg' => 6500],
            ['berat_kg' => 1300, 'harga_per_kg' => 6500],
        ], 0, $biaya);

        $this->assertTrue($r['sudah_panen']);
        $this->assertEquals(3100.0, $r['total_berat_kg']);
        $this->assertSame(20150000, $r['pendapatan_kotor']);
        $this->assertSame(0, $r['bagian_pemilik']);
        $this->assertSame(20150000, $r['pendapatan_petani']);
        $this->assertSame(5385000, $r['total_biaya']);
        $this->assertSame(14765000, $r['untung_bersih']);
        $this->assertSame(73, $r['margin_persen']);
        $this->assertSame(1737, $r['biaya_per_kg']);
    }

    public function test_lahan_milik_sendiri_tanpa_biaya_sewa(): void
    {
        $r = RingkasanKeuangan::dariAngka(
            [['berat_kg' => 1750, 'harga_per_kg' => 6400]],
            0,
            ['benih' => 300000, 'pupuk' => 900000, 'obat' => 150000, 'tenaga_kerja' => 800000, 'alat_mesin' => 230000]
        );

        $this->assertSame(11200000, $r['pendapatan_kotor']);
        $this->assertSame(2380000, $r['total_biaya']);
        $this->assertSame(8820000, $r['untung_bersih']);
        $this->assertSame(79, $r['margin_persen']);
        $this->assertSame(1360, $r['biaya_per_kg']);
    }

    public function test_lahan_bagi_hasil_memotong_bagian_pemilik(): void
    {
        $r = RingkasanKeuangan::dariAngka(
            [['berat_kg' => 1000, 'harga_per_kg' => 6000]],
            50,
            ['pupuk' => 600000, 'tenaga_kerja' => 400000]
        );

        $this->assertSame(6000000, $r['pendapatan_kotor']);
        $this->assertSame(3000000, $r['bagian_pemilik']);
        $this->assertSame(3000000, $r['pendapatan_petani']);
        $this->assertSame(1000000, $r['total_biaya']);
        $this->assertSame(2000000, $r['untung_bersih']);
        $this->assertSame(67, $r['margin_persen']);
    }

    public function test_belum_panen_untung_negatif_dan_tanpa_margin(): void
    {
        $r = RingkasanKeuangan::dariAngka([], 0, ['pupuk' => 500000]);

        $this->assertFalse($r['sudah_panen']);
        $this->assertSame(0, $r['pendapatan_petani']);
        $this->assertSame(-500000, $r['untung_bersih']);
        $this->assertNull($r['margin_persen']);
        $this->assertNull($r['biaya_per_kg']);
    }
}