<?php

namespace Database\Factories;

use App\Models\Employee;
use App\Models\JobPosition;
use Closure;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\EmployeeJob>
 */
class EmployeeJobFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'job_position_id' => JobPosition::factory(),
            'employee_id' => Employee::factory()
        ];
    }

    public function afterCreating(Closure $callback)
    {
        
    }
}
