<?php

namespace Database\Factories;

use App\Enums\ProductCategory;
use App\Enums\ProductStatus;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id_pengguna' => null,
            'nama' => fake()->words(3, true),
            'kategori' => fake()->randomElement(ProductCategory::cases()),
            'nama_unit' => 'Unit TEFA Politani',
            'harga' => fake()->numberBetween(10000, 250000),
            'satuan' => fake()->randomElement(['kg', 'pack', 'batang', 'paket', 'hari']),
            'stok' => fake()->numberBetween(1, 50),
            'status' => ProductStatus::Available,
            'unggulan' => false,
            'deskripsi' => fake()->paragraph(),
            'path_gambar' => null,
            'kontak_wa' => '6281234567890',
        ];
    }

    public function unggulan(): static
    {
        return $this->state(fn (array $attributes) => [
            'unggulan' => true,
        ]);
    }

    public function habis(): static
    {
        return $this->state(fn (array $attributes) => [
            'stok' => 0,
            'status' => ProductStatus::OutOfStock,
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ProductStatus::Draft,
        ]);
    }
}
