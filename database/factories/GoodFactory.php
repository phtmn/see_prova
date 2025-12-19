<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Good>
 */
class GoodFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->create(),
            'slug' => fake()->slug(2),
            'title' => fake()->sentence(),
            'description' => fake()->sentence(),
            'is_visible' => fake()->boolean(40),
            'image' => fake()->image(),
            'goal' => fake()->randomElement(['Dar', 'Descartar', 'Desfazer', 'Devolver', 'Doar', 'Encontrar', 'Reciclar'])
        ];
    }
}
