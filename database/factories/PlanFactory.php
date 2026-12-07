<?php

namespace Database\Factories;

use App\Enums\BillingCycle;
use App\Models\Plan;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Plan>
 */
class PlanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = rtrim(fake()->unique()->sentence(2), '.');

        return [
            'name' => Str::title($name),
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(10, 999),
            'description' => fake()->sentence(),
            'price_cents' => fake()->randomElement([5990, 9990, 49900, 69900]),
            'billing_cycle' => BillingCycle::Monthly,
            'features' => [
                'Acesso completo a todos os cursos',
                'Trilhas guiadas de tecnologia',
                'Novas aulas toda semana',
            ],
            'is_featured' => false,
            'is_active' => true,
            'sort_order' => 1,
        ];
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_featured' => true,
        ]);
    }

    public function yearly(): static
    {
        return $this->state(fn (array $attributes): array => [
            'billing_cycle' => BillingCycle::Yearly,
            'price_cents' => 49900,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_active' => false,
        ]);
    }
}
