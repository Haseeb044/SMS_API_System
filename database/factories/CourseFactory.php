<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    protected $model = Course::class;

    public function definition(): array
    {
        $code = strtoupper(fake()->unique()->bothify('??###'));

        return [
            'name' => fake()->randomElement([
                'Web Development',
                'Database Systems',
                'Object Oriented Programming',
                'Software Engineering',
                'Computer Networks',
            ]),
            'code' => $code,
            'description' => fake()->sentence(12),
            'credit_hours' => fake()->numberBetween(2, 4),
        ];
    }
}