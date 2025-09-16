<?php

namespace Database\Factories;

use App\Enums\Product\Unit;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<\App\Models\OrderProduct> */
class OrderProductFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'name' => $this->faker->text(),
            'quantity' => $this->faker->randomNumber(),
            'unit' => $this->faker->randomElement(array: Unit::cases()),
        ];
    }
}
