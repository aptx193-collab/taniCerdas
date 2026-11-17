<?php

use Illuminate\Support\Facades\DB;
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
        // Satu lahan hanya boleh punya satu musim berstatus berjalan.
        DB::statement("create unique index musim_berjalan_unik on musim_tanam (lahan_id) where status = 'berjalan'");
    }

    public function down(): void
    {
        DB::statement('drop index if exists musim_berjalan_unik');
    }
};
