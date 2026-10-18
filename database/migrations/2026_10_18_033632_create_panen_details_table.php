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
        Schema::create('panen_detail', function (Blueprint $table) {
            $table->id();
            $table->foreignId('panen_id')->constrained('panen')->cascadeOnDelete();
            $table->decimal('berat_kg', 8, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('panen_detail');
    }
};
