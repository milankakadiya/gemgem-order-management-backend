<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'customer_name' => $this->faker->name(),
            'item_name' => $this->faker->randomElement([
                'Diamond Ring', 'Gold Necklace', 'Pearl Earrings',
                'Silver Bracelet', 'Ruby Pendant', 'Emerald Ring',
                'Sapphire Brooch', 'Platinum Watch', 'Crystal Anklet'
            ]),
            'price' => $this->faker->randomFloat(2, 50, 5000),
            'status' => $this->faker->randomElement(['pending', 'paid', 'cancelled']),
        ];
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
        ]);
    }

    public function paid(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'paid',
        ]);
    }
}
