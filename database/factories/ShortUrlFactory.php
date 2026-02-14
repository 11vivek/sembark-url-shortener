<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ShortUrl>
 */
class ShortUrlFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'original_url'=>$this->faker->url(),
            'short_code'=>\Illuminate\Support\Str::random(6),
            'user_id'=>1,
            'company_id'=>1
        ];
    }
}
