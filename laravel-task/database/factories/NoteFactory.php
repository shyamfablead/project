<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class NoteFactory extends Factory
{
    public function definition(): array
    {
        return [

            'category_id' => Category::query()
                ->inRandomOrder()
                ->value('id'),

            'title' => fake()->sentence(4),

            'description' => fake()->paragraph(),

            'is_completed' => fake()->boolean(),

        ];
    }
}
