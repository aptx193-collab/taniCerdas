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
        Schema::create('ai_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('musim_tanam_id')->nullable()->constrained('musim_tanam')->nullOnDelete();
            $table->text('input_teks');
            $table->json('output_json')->nullable();
            $table->string('status', 20);
            $table->string('pesan_error')->nullable();
            $table->unsignedInteger('waktu_respon_ms')->nullable();
            $table->boolean('dikoreksi')->default(false);
            $table->timestamp('disimpan_pada')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_logs');
    }
};
