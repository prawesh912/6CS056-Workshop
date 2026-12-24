<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@example.com')->first();
        if (! $admin) {
            return;
        }

        $courses = [
            ['name' => 'Laravel Fundamentals', 'description' => 'Routing, Blade, and Eloquent basics', 'duration' => 8, 'fee' => 12000, 'difficulty' => 'Easy', 'is_active' => true],
            ['name' => 'Advanced Laravel MVC', 'description' => 'Form Requests, Gates, and Policies', 'duration' => 10, 'fee' => 16000, 'difficulty' => 'Medium', 'is_active' => true],
            ['name' => 'REST API Engineering', 'description' => 'JSON APIs with Sanctum and Resources', 'duration' => 6, 'fee' => 14000, 'difficulty' => 'Medium', 'is_active' => true],
            ['name' => 'Tailwind CSS Mastery', 'description' => 'Mobile-first responsive design systems', 'duration' => 4, 'fee' => 9000, 'difficulty' => 'Easy', 'is_active' => true],
            ['name' => 'Full Stack Capstone', 'description' => 'Production deployment and optimization', 'duration' => 12, 'fee' => 25000, 'difficulty' => 'Hard', 'is_active' => true],
        ];

        foreach ($courses as $course) {
            $admin->courses()->firstOrCreate(['name' => $course['name']], $course);
        }
    }
}
