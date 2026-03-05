<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Lesson>
 */
class LessonFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'course_id' => Course::factory(), // Auto-buat Course jika tidak disediakan
            'title' => fake()->sentence(),
            'video_url' => 'https://example.com/video/'.fake()->uuid(),
            'content' => fake()->paragraphs(3, true), // 3 paragraf digabung jadi string
            'order' => $this->faker->numberBetween(1, 100),
        ];
    }
}
