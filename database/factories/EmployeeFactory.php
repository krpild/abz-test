<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Faker;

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
        $faker = Faker\Factory::create('uk_UA');
        return [
            'name' => fake()->name(),
            'job' => fake()->jobTitle(),
            'phone_number' => $faker->e164PhoneNumber(),
            'email' => fake()->email(),
            'salary' => '$' . strval(rand(10, 100) * 1000)
        ];
    }
}
