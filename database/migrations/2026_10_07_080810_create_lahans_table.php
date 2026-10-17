<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('lahan', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->string('nama_lahan');
        $table->unsignedInteger('luas_m2');
        $table->enum('status', ['milik', 'sewa', 'bagi_hasil']);
        $table->unsignedBigInteger('biaya_sewa')->nullable();
        $table->unsignedTinyInteger('persen_bagi_hasil')->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('lahan');
}
};
