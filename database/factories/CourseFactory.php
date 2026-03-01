<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Course>
 */
class CourseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence();
        return [
            // Jika instructor_id tidak diberikan, buat user instructor baru
            'instructor_id' => User::factory()->state(['role' => 'instructor']),
            'title' => $title,
            // Slug = judul yang di-lowercase dan spasi diganti strip
            'slug' => Str::slug($title).'-'.fake()->unique()->randomNumber(5),
            'description' => fake()->paragraph(),
            'price' => fake()->randomFloat(2, 10, 100),
            'published_at' => null,  // Default: belum dipublish (draft)
        ];
    }

    /**
     * Factory State: kursus yang sudah dipublish.
     * Penggunaan: Course::factory()->published()->create()
     */
    public function published(): static
    {
        return $this->state(fn () => ['published_at' => now()]);
    }

    /** Factory State: kursus yang belum dipublish (draft). */
    public function unpublished(): static
    {
        return $this->state(fn () => ['published_at' => null]);
    }

    /** Factory State: kursus gratis (harga 0). */
    public function free(): static
    {
        return $this->state(fn () => ['price' => 0]);
    }
}
