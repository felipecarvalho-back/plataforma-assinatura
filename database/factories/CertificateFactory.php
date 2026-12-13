<?php

namespace Database\Factories;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Certificate>
 */
class CertificateFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'course_id' => Course::factory(),
            'code' => 'DS-'.now()->format('Y').'-'.Str::upper(Str::random(8)),
            'workload_hours' => fake()->numberBetween(4, 24),
            'issued_at' => now(),
        ];
    }
}
