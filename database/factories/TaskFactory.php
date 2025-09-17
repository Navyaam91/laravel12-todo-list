<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{
    public function definition(): array
    {
        $complete = $this->faker->boolean(40);

        return [
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(),
            'complete' => $complete,
            'completed_at' => $complete ? now() : null,
        ];
    }
}
