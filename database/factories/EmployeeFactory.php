<?php

namespace Database\Factories;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Role;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class EmployeeFactory extends Factory
{
    protected $model = Employee::class;

    public function definition(): array
    {
        return [
            'fullname' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'phone_number' => $this->faker->phoneNumber(),
            'address' => $this->faker->address(),
            'birth_date' => $this->faker->dateTimeBetween('-40 years', '-20 years'),
            'hire_date' => Carbon::now(),
            'status' => $this->faker->randomElement(['active', 'inactive']),
            'salary' => $this->faker->randomFloat(2, 3000, 6000),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),

            'department_id' => Department::factory(),
            'role_id' => Role::factory(),
        ];
    }
}
