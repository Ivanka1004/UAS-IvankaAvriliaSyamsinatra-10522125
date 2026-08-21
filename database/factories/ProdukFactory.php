<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Kategori;

class ProdukFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama_produk' => fake()->firstName(),
            'id_kategori_produk' => Kategori::all()->random()->id,
            'stok' => fake()->randomNumber(2),
            'harga_produk' => fake()->numberBetween(10000, 100000),
        ];
    }
}