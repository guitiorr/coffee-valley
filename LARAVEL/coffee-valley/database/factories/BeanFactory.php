<?php

namespace Database\Factories;

use App\Models\Bean;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Bean>
 */
class BeanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->word() . ' Bean',
            'price' => fake()->randomFloat(2, 5, 20),
            'description' => fake()->sentence(),
            'recordStatus' => 'A',
            'createdBy' => 'SYSTEM',
            'createdDate' => now(),
            'modifiedDate' => now(),
            'modifiedBy' => 'SYSTEM',
        ];
    }
}
