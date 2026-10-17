<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Lahan;
use App\Models\MusimTanam;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
{
    $petani = User::factory()->create([
        'name' => 'Pak Slamet',
        'email' => 'slamet@tanicerdas.test',
    ]);

    $kulon = Lahan::factory()->for($petani)->sewa()->create(['nama_lahan' => 'Sawah Kulon', 'luas_m2' => 5000]);
    MusimTanam::buatUntuk($kulon, ['nama' => 'MT 1', 'jenis_padi' => 'Ciherang', 'tanggal_tanam' => '2026-01-12']);
    Lahan::factory()->for($petani)->create(['nama_lahan' => 'Sawah Kidul', 'luas_m2' => 3000]);
    Lahan::factory()->for($petani)->bagiHasil()->create(['nama_lahan' => 'Sawah Tengah', 'luas_m2' => 4000]);
}
}
