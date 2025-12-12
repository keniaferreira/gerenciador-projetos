<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{
    protected $model = Task::class;

    public function definition(): array
    {
        return [
            'title' => fake()->sentence(),
            'completed' => false,
            'project_id' => Project::factory(),
            'difficulty' => fake()->randomElement(['baixa', 'media', 'alta']),
        ];
    }
}

