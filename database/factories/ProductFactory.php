<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $this->faker->words(2, true), // islam htaeem
            'price' => $this->faker->numberBetween(100, 1000),
            'category_id' => $this->faker->numberBetween(21, 30)
        ];
    }
}