<?php

namespace Tests\Feature;

use App\Models\Lahan;
use App\Models\MusimTanam;
use App\Services\AiGagal;
use App\Services\AiService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/** Tes ini tidak menyentuh database dan tidak memanggil API sungguhan. */
class AiServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config(['ai.api_key' => 'kunci-tes', 'ai.base_url' => 'https://ai.test/v1', 'ai.model' => 'model-tes', 'ai.json_mode' => true]);
    }

    private function musim(string $status = 'sewa'): MusimTanam
    {
        $musim = new MusimTanam(['nama' => 'MT 1']);
        $musim->setRelation('lahan', new Lahan(['status' => $status]));

        return $musim;
    }

    private function balasan(string $isi, int $status = 200)
    {
        return Http::response(['choices' => [['message' => ['content' => $isi]]]], $status);
    }

    public function test_kalimat_menjadi_dua_entri(): void
    {
        Http::fake(['*' => $this->balasan(json_encode(['entri' => [
            ['kategori' => 'pupuk', 'item' => 'Urea', 'jumlah' => 5, 'satuan' => 'karung', 'biaya' => 450000, 'tanggal' => now()->format('Y-m-d')],
            ['kategori' => 'tenaga_kerja', 'item' => 'Upah tanam', 'jumlah' => 6, 'satuan' => 'orang', 'biaya' => 600000],
        ]]))]);

        $hasil = (new AiService)->parseBiaya('beli urea 5 karung 450rb, upah tanam 6 orang 600rb', $this->musim());

        $this->assertCount(2, $hasil['entri']);
        $this->assertSame('pupuk', $hasil['entri'][0]['kategori']);
        $this->assertSame(450000, $hasil['entri'][0]['biaya']);
        $this->assertSame(now()->format('Y-m-d'), $hasil['entri'][1]['tanggal']);
        $this->assertSame([], $hasil['peringatan']);
        Http::assertSent(fn ($r) => $r->hasHeader('Authorization', 'Bearer kunci-tes') && $r['model'] === 'model-tes');
    }

    public function test_sewa_lahan_pada_lahan_milik_dialihkan_ke_lainnya(): void
    {
        Http::fake(['*' => $this->balasan(json_encode(['entri' => [
            ['kategori' => 'sewa_lahan', 'item' => 'Sewa traktor', 'jumlah' => 1, 'biaya' => 300000],
        ]]))]);

        $hasil = (new AiService)->parseBiaya('sewa traktor 300rb', $this->musim('milik'));

        $this->assertSame('lainnya', $hasil['entri'][0]['kategori']);
        $this->assertNotEmpty($hasil['entri'][0]['catatan']);
    }

    public function test_kategori_tidak_dikenal_menjadi_lainnya(): void
    {
        Http::fake(['*' => $this->balasan(json_encode(['entri' => [
            ['kategori' => 'asing', 'item' => 'Kantong plastik', 'biaya' => 20000],
        ]]))]);

        $hasil = (new AiService)->parseBiaya('beli kantong plastik 20rb', $this->musim());

        $this->assertSame('lainnya', $hasil['entri'][0]['kategori']);
        $this->assertSame(1.0, $hasil['entri'][0]['jumlah']);
    }

    public function test_json_rusak_menjadi_ai_gagal(): void
    {
        Http::fake(['*' => $this->balasan('ini bukan json sama sekali')]);

        $this->expectException(AiGagal::class);
        (new AiService)->parseBiaya('beli urea 450rb', $this->musim());
    }

    public function test_koneksi_gagal_menjadi_ai_gagal(): void
    {
        Http::fake(fn () => throw new ConnectionException('waktu habis'));

        $this->expectException(AiGagal::class);
        (new AiService)->parseBiaya('beli urea 450rb', $this->musim());
    }

    public function test_http_error_menjadi_ai_gagal(): void
    {
        Http::fake(['*' => Http::response('galat server', 500)]);

        $this->expectException(AiGagal::class);
        (new AiService)->parseBiaya('beli urea 450rb', $this->musim());
    }

    public function test_batas_pemakaian_429_memberi_pesan_khusus(): void
    {
        Http::fake(['*' => Http::response('terlalu banyak', 429)]);

        try {
            (new AiService)->parseBiaya('beli urea 450rb', $this->musim());
            $this->fail('Seharusnya melempar AiGagal');
        } catch (AiGagal $e) {
            $this->assertStringContainsString('sibuk', $e->getMessage());
        }
    }

    public function test_tanpa_kunci_tidak_memanggil_api(): void
    {
        config(['ai.api_key' => null]);
        Http::fake();

        try {
            (new AiService)->parseBiaya('beli urea 450rb', $this->musim());
            $this->fail('Seharusnya melempar AiGagal');
        } catch (AiGagal) {
            Http::assertNothingSent();
            $this->assertTrue(true);
        }
    }

    public function test_bagian_tanpa_nominal_dilewati(): void
    {
        Http::fake(['*' => $this->balasan(json_encode(['entri' => [
            ['kategori' => 'pupuk', 'item' => 'Urea', 'jumlah' => 5, 'satuan' => 'karung', 'biaya' => 450000],
            ['kategori' => 'obat', 'item' => 'Insektisida', 'jumlah' => 2],
        ]]))]);

        $hasil = (new AiService)->parseBiaya('beli urea 5 karung 450rb dan insektisida 2 botol', $this->musim());

        $this->assertCount(1, $hasil['entri']);
        $this->assertStringContainsString('dilewati', $hasil['peringatan'][0]);
    }
}