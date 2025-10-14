<?php

namespace Database\Factories;

use App\Models\JobPosition;
use Illuminate\Database\Eloquent\Factories\Factory;
use Faker;
use phpDocumentor\Reflection\PseudoTypes\LowercaseString;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Employee>
 */
class EmployeeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    
    
    public function definition(): array
    {
        $lastName = fake()->lastName();
        return [
            'photo' => 'placeholder.jpg',
            'name' => fake()->firstName() . " " . $lastName,
            'phone_number' => fake()->numerify('+380 (##) ### ## ##'),
            'email' => strtolower($lastName) . "@gmail.com",
            'salary' => rand(10, 100) * 1000,
            'employment_date' => fake()->date('d.m.y'),
            'supervisor_id' => null
        ];
    }
}
