<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('biaya_perawatan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('musim_tanam_id')->constrained('musim_tanam')->cascadeOnDelete();
            $table->date('tanggal');
            $table->enum('kategori', ['benih', 'pupuk', 'obat', 'tenaga_kerja', 'alat_mesin', 'pengairan', 'sewa_lahan', 'lainnya']);
            $table->string('jenis', 60)->nullable();
            $table->string('item', 100);
            $table->decimal('jumlah', 12, 2)->default(1);
            $table->string('satuan', 30)->nullable();
            $table->unsignedBigInteger('harga_satuan')->nullable();
            $table->unsignedSmallInteger('jumlah_orang')->nullable();
            $table->unsignedSmallInteger('hari_kerja')->nullable();
            $table->unsignedBigInteger('biaya');
            $table->string('sumber_input', 20)->default('manual');
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('biaya_perawatans');
    }
};
