<?php

namespace Database\Factories;

use App\Models\Brand;
use App\Models\Media;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $brands = Brand::all();

        return [
            'name' => $this->faker->word,
            'code' => $this->faker->unique()->randomNumber(6, true),
            'media_id' => Media::factory()->create(),
            'brand_id' => $brands->random()->id,
            'quantity' => $this->faker->numberBetween(1, 100),
            'short_description' => $this->faker->sentence,
            'description' => $this->faker->sentence,
            'discount_price' => $this->faker->randomFloat(2, 10, 100),
            'price' => $this->faker->randomFloat(2, 10, 100),
            'is_active' => $this->faker->boolean(),
        ];
    }
}
