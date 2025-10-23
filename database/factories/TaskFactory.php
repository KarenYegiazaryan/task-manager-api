<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Category;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'category_id' => Category::factory(),
            'creator_id' => User::factory(['role' => 'creator']),
            'assignee_id' => User::factory(['role' => 'assignee']),
            'status' => fake()->randomElement(['pending', 'in_progress', 'completed']),
        ];
    }
}
