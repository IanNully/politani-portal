<?php

namespace Database\Factories;

use App\Enums\PostType;
use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    protected $model = Post::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id_pengguna' => null,
            'jenis' => fake()->randomElement(PostType::cases()),
            'judul' => fake()->sentence(5),
            'isi' => fake()->paragraphs(2, true),
            'terbit_pada' => now()->subDay(),
        ];
    }

    public function berita(): static
    {
        return $this->state(fn (array $attributes) => [
            'jenis' => PostType::News,
        ]);
    }

    public function pengumuman(): static
    {
        return $this->state(fn (array $attributes) => [
            'jenis' => PostType::Announcement,
        ]);
    }

    public function belumTerbit(): static
    {
        return $this->state(fn (array $attributes) => [
            'terbit_pada' => null,
        ]);
    }
}
