<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFatoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model =\App\Models\ProductModel::class;
    public function definition(): array
    {
        return [
            'name'=>$this->faker->word(),
            'sku'=>$this->faker->unique()->numerify('SKU-#####'),
            'price'=>$this->faker->randomFloat(2,1,1000),
            'stock_quantity'=>$this->faker->numberBetween(0,100),
            'category_id'=>\App\Models\CategoryModel::factory(),
            //
        ];
    }
}
