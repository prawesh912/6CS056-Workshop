<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Workshop2MvcTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_mvc_and_age_accessor(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get(route('students.index'))->assertOk()->assertSee('student-table-body');

        $this->actingAs($user)->post(route('students.store'), [
            'name' => 'Sita Rai',
            'email' => 'sita@example.com',
            'phone' => '9800000001',
            'address' => 'Pokhara',
            'date_of_birth' => '2000-01-15',
        ])->assertRedirect(route('students.index'));

        $student = Student::firstOrFail();
        $this->assertNotNull($student->age);

        $this->actingAs($user)->get(route('students.show', $student))
            ->assertOk()
            ->assertSee('15 Jan 2000')
            ->assertSee((string) $student->age);

        $this->actingAs($user)->get(route('students.edit', $student))
            ->assertOk()
            ->assertSee('2000-01-15');

        $this->actingAs($user)->put(route('students.update', $student), [
            'name' => 'Sita Lama',
            'email' => 'sita@example.com',
            'phone' => '9800000002',
            'address' => 'Bhaktapur',
            'date_of_birth' => '2000-01-15',
        ])->assertRedirect(route('students.show', $student));

        $this->actingAs($user)->get('/students/9999')->assertNotFound();
        $this->actingAs($user)->delete(route('students.destroy', $student))->assertRedirect(route('students.index'));
        $this->assertDatabaseCount('students', 0);
    }

    public function test_course_mvc_and_casts(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post(route('courses.store'), [
            'name' => 'REST APIs',
            'description' => 'Build APIs in Laravel',
            'duration' => 8,
            'fee' => 12500.5,
            'difficulty' => 'Medium',
            'is_active' => '1',
        ])->assertRedirect(route('courses.index'));

        $course = Course::firstOrFail();
        $this->assertTrue($course->is_active);
        $this->assertSame('12500.50', $course->fee);

        $this->actingAs($user)->get(route('courses.show', $course))->assertOk()->assertSee('12,500.50');
        $this->actingAs($user)->delete(route('courses.destroy', $course))->assertRedirect(route('courses.index'));
        $this->assertDatabaseCount('courses', 0);
    }
}
