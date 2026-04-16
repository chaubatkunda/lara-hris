<?php

namespace Database\Factories;

use App\Models\Employee;
use App\Models\Presence;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class PresenceFactory extends Factory
{
    protected $model = Presence::class;

    public function definition(): array
    {
        return [
            'check_in' => Carbon::now(),
            'check_out' => Carbon::now()->addHours(8),
            'date' => Carbon::now(),
            'status' => $this->faker->randomElement(['present', 'present']),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),

            'employee_id' => Employee::factory(),
        ];
    }
}
