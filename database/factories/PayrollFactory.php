<?php

namespace Database\Factories;

use App\Models\Employee;
use App\Models\Payroll;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class PayrollFactory extends Factory
{
    protected $model = Payroll::class;

    public function definition(): array
    {
        return [
            'salary' => $this->faker->randomFloat(2, 3000, 6000),
            'bonuses' => $this->faker->randomFloat(2, 2000, 4000),
            'deductions' => $this->faker->randomFloat(2, 500, 1000),
            'net_salary' => $this->faker->randomFloat(2, 3000, 6000),
            'pay_date' => Carbon::now(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),

            'employee_id' => Employee::factory(),
        ];
    }
}
