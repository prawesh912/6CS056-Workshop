<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Workshop1CrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_crud_workflow(): void
    {
        $this->get('/students')->assertOk()->assertSee('No students found.');
        $this->get('/students/create')->assertOk()->assertSee('Create Student');
        $this->post('/students', [])->assertSessionHasErrors(['name', 'email', 'phone']);

        $this->post('/students', [
            'name' => 'Prawesh Gupta',
            'email' => 'prawesh@example.com',
            'phone' => '9841000000',
            'address' => 'Kathmandu',
            'date_of_birth' => '2003-05-10',
        ])->assertRedirect('/students');

        $student = Student::firstOrFail();

        $this->post('/students', [
            'name' => 'Duplicate',
            'email' => 'prawesh@example.com',
            'phone' => '9841111111',
        ])->assertSessionHasErrors(['email']);

        $this->get('/students')->assertOk()->assertSee('Prawesh Gupta');
        $this->get("/students/{$student->id}")->assertOk()->assertSee('Kathmandu');
        $this->get('/students/9999')->assertNotFound();

        $this->put("/students/{$student->id}", [
            'name' => 'Prawesh K. Gupta',
            'email' => 'prawesh@example.com',
            'phone' => '9841999999',
            'address' => 'Lalitpur',
            'date_of_birth' => '2003-05-10',
        ])->assertRedirect("/students/{$student->id}");
        $this->assertDatabaseHas('students', ['name' => 'Prawesh K. Gupta', 'address' => 'Lalitpur']);

        $this->delete("/students/{$student->id}")->assertRedirect('/students');
        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    public function test_course_crud_workflow(): void
    {
        $this->get('/courses')->assertOk()->assertSee('No courses found.');
        $this->get('/courses/create')->assertOk()->assertSee('Create Course');
        $this->post('/courses', ['difficulty' => 'Impossible'])
            ->assertSessionHasErrors(['name', 'duration', 'fee', 'difficulty']);

        $this->post('/courses', [
            'name' => 'Laravel Development',
            'description' => 'Full stack web dev',
            'duration' => 12,
            'fee' => 15000,
            'difficulty' => 'Medium',
            'is_active' => '1',
        ])->assertRedirect('/courses');

        $course = Course::firstOrFail();
        $this->get("/courses/{$course->id}")->assertOk()->assertSee('Laravel Development');
        $this->put("/courses/{$course->id}", [
            'name' => 'Advanced Laravel',
            'description' => 'MVC and APIs',
            'duration' => 16,
            'fee' => 20000,
            'difficulty' => 'Hard',
            'is_active' => '0',
        ])->assertRedirect("/courses/{$course->id}");
        $this->assertDatabaseHas('courses', ['name' => 'Advanced Laravel', 'difficulty' => 'Hard', 'is_active' => 0]);

        $this->delete("/courses/{$course->id}")->assertRedirect('/courses');
        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }
}
