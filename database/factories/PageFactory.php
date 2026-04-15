<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PageFactory extends Factory
{
    public function definition(): array
    {
        return [
            'slug' => $this->faker->slug(),
            'title' => $this->faker->sentence(3),
            'content' => $this->faker->paragraphs(5, true),
            'meta_title' => $this->faker->sentence(3),
            'meta_description' => $this->faker->sentence(),
            'is_published' => true,
            'order' => 0,
        ];
    }
}