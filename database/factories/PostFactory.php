<?php

namespace Database\Factories;

use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(2, true),
            'parent_id' => 0,
            'description' => fake()->sentence(),
            'content' => '<p>'.fake()->paragraph().'</p>',
            'active' => 1,
        ];
    }
}
