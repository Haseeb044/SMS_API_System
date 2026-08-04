<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;
use Illuminate\Database\Seeder;

class EnrollmentSeeder extends Seeder
{
    public function run(): void
    {
        $students = Student::query()->inRandomOrder()->take(8)->get();
        $courses = Course::query()->inRandomOrder()->take(4)->get();

        foreach ($students as $student) {
            $studentCourses = $courses->random(min(2, $courses->count()));

            foreach ($studentCourses as $course) {
                Enrollment::query()->firstOrCreate([
                    'student_id' => $student->id,
                    'course_id' => $course->id,
                ], [
                    'enrolled_at' => now()->subDays(fake()->numberBetween(1, 45)),
                    'status' => fake()->randomElement(['active', 'completed']),
                ]);
            }
        }
    }
}