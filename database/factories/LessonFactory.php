<?php

namespace Database\Factories;

use App\Models\CourseModule;
use App\Models\Lesson;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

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
        $title = rtrim(fake()->unique()->sentence(4), '.');

        return [
            'course_module_id' => CourseModule::factory(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(10, 999),
            'summary' => fake()->sentence(10),
            'content' => fake()->paragraphs(3, true),
            'video_url' => 'https://example.com/videos/'.Str::slug($title).'.mp4',
            'duration_minutes' => fake()->numberBetween(8, 35),
            'is_free_preview' => false,
            'sort_order' => fake()->numberBetween(1, 20),
        ];
    }

    public function freePreview(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_free_preview' => true,
        ]);
    }
}
