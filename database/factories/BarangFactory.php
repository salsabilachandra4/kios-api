<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BarangFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama_barang' => $this->faker->word(),
            'kategori' => $this->faker->randomElement(['Makanan', 'Minuman', 'Alat Tulis', 'Kebutuhan']),
            'harga' => $this->faker->numberBetween(1000, 50000),
            'stok' => $this->faker->numberBetween(1, 100),
        ];
    }
}
