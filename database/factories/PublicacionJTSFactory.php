<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PublicacionJTS>
 */
class PublicacionJTSFactory extends Factory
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
            'user_id' => 1,
            'title' => $this->faker->sentence(),
            'content' => $this->faker->paragraphs(3, true),
            'excerpt' => $this->faker->text(100),
            'views' => $this->faker->numberBetween(0, 1000),
            'category' => $this->faker->randomElement(['Aventura', 'Accion', 'Estilo de vida', 'Educación', 'Tecnología']),
            'published_at' => $this->faker->optional()->dateTime(),
            'is_published' => $this->faker->boolean(80),
        ];
    }
}
