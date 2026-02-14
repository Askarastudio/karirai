<?php

namespace Database\Factories;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProfileFactory extends Factory
{
    protected $model = Profile::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'ocean' => [
                'O' => fake()->numberBetween(1, 100),
                'C' => fake()->numberBetween(1, 100),
                'E' => fake()->numberBetween(1, 100),
                'A' => fake()->numberBetween(1, 100),
                'N' => fake()->numberBetween(1, 100),
            ],
            'interests' => fake()->words(3, true),
            'extracted_skills' => [fake()->word(), fake()->word(), fake()->word()],
            'embedding' => null,
        ];
    }
}
