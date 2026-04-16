<?php

namespace Database\Factories;

use App\Models\Employee;
use App\Models\LeaveRequest;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class LeaveRequestFactory extends Factory
{
    protected $model = LeaveRequest::class;

    public function definition(): array
    {
        return [
            'leave_type' => $this->faker->randomElement([
                'Sick Leave', 'Vacation Leave', 'Personal Leave'
            ]),
            'start_date' => Carbon::now(),
            'end_date' => Carbon::now()->addDays(3),
            'status' => $this->faker->randomElement([
                'pending', 'approved', 'rejected'
            ]),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),

            'employee_id' => Employee::factory(),
        ];
    }
}
