<?php

namespace Database\Factories;

use App\Models\Employee;
use App\Models\Task;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class TaskFactory extends Factory
{
    protected $model = Task::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph,
            'due_date' => Carbon::now()->addDays(3),
            'status' => $this->faker->randomElement(['done', 'pending']),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
            'employee_id' => Employee::factory(),
        ];
    }
}
