<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
class CategoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $this->faker->words(2, true), // islam htaeem
            'description' => $this->faker->sentence(5)
        ];
    }
}
