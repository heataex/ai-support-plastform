<?php

namespace Database\Factories;

use App\Models\Faq;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Faq>
 */
class FaqFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'website_id' => null,
            'question' => fake()->sentence(),
            'answer' => fake()->paragraph(),
            'keywords' => fake()->words(3, true),
            'is_active' => true,
        ];
    }
}
