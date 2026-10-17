<?php

namespace Database\Factories;

use App\Models\Lahan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Lahan>
 */
class LahanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
{
    return [
        'nama_lahan' => 'Sawah ' . fake()->randomElement(['Kulon', 'Kidul', 'Tengah', 'Wetan']),
        'luas_m2' => fake()->numberBetween(2000, 8000),
        'status' => 'milik',
    ];
}

public function sewa(): static
{
    return $this->state(fn () => ['status' => 'sewa', 'biaya_sewa' => 1500000]);
}

public function bagiHasil(): static
{
    return $this->state(fn () => ['status' => 'bagi_hasil', 'persen_bagi_hasil' => 50]);
}
}
