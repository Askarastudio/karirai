<?php

namespace Database\Factories;

use App\Models\Job;
use Illuminate\Database\Eloquent\Factories\Factory;

class JobFactory extends Factory
{
    protected $model = Job::class;

    public function definition(): array
    {
        return [
            'title' => fake()->jobTitle(),
            'family' => fake()->randomElement(['Technology', 'Healthcare', 'Business', 'Education', 'Engineering']),
            'summary' => fake()->paragraph(),
            'salary_low' => fake()->numberBetween(30000, 60000),
            'salary_high' => fake()->numberBetween(60000, 120000),
            'job_embedding' => null,
        ];
    }
}
