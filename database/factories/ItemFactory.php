<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Item>
 */
class ItemFactory extends Factory
{
    protected $model = Item::class;

    public function definition()
    {
        return [
            'category_id' => Category::factory(),
            'name' => fake()->unique()->bothify('Barang ???-###'), // 12 karakter, aman untuk aturan 5-80
            'price' => fake()->numberBetween(2, 500) * 1000,
            'stock' => fake()->numberBetween(1, 50),
            'photo' => null,
        ];
    }

    /**
     * Barang yang stoknya habis.
     *
     * @return static
     */
    public function outOfStock()
    {
        return $this->state(fn (array $attributes) => ['stock' => 0]);
    }
}
