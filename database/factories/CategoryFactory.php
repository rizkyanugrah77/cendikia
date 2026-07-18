<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $name = $this->faker->unique()->randomElement([
                'Fiksi',
                'Non-Fiksi',
                'Ilmu Pengetahuan',
                'Seni',
                'Teknologi',
                'Bisnis',
                'Kesehatan',
                'Kuliner',
                'Sains',
                'Matematika',
                'Fisika',
                'Kimia',
                'Biologi',
            ]),
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(4)),
        ];
    }
}
