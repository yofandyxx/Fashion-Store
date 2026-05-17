<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = $this->faker->unique()->words(3, true);

        return [
            'category_id' => Category::query()->inRandomOrder()->value('id')
                ?? Category::create(['name' => 'Default Category', 'slug' => 'default-category'])->id,
            'name' => Str::title($name),
            'slug' => Str::slug($name) . '-' . Str::lower(Str::random(6)),
            'description' => $this->faker->paragraph(),
            'short_description' => $this->faker->sentence(),
            'price' => $this->faker->numberBetween(50000, 1000000),
            'sale_price' => $this->faker->boolean(30) ? $this->faker->numberBetween(30000, 800000) : null,
            'stock' => $this->faker->numberBetween(5, 100),
            'sku' => 'SKU-' . Str::upper(Str::random(10)),
            'image' => 'https://picsum.photos/seed/' . Str::random(8) . '/400/500',
            'gallery' => [],
            'sizes' => ['S', 'M', 'L', 'XL'],
            'colors' => ['Black', 'White', 'Blue'],
            'tags' => ['fashion', 'new'],
            'is_featured' => $this->faker->boolean(35),
            'is_active' => true,
            'views' => $this->faker->numberBetween(0, 500),
        ];
    }
}
