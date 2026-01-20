<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UserJTS>
 */
class UserJTSFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
            'name' => $this->faker->name(),
            'username' => $this->faker->unique()->userName(),
            'role' => 'user',
            'active' => true,
            'email' => $this->faker->unique()->safeEmail(),
            'password' => bcrypt('password'), // password
        ];
    }
}
