<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Workshop3ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_students_rest_api_crud(): void
    {
        $this->getJson('/api/students')->assertOk()->assertJson(['data' => []]);

        // 422 Validation
        $this->postJson('/api/students', [])->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email', 'phone']);

        // 201 Created
        $create = $this->postJson('/api/students', [
            'name' => 'Aarav Shrestha',
            'email' => 'aarav@example.com',
            'phone' => '9801112222',
            'address' => 'Kathmandu',
            'date_of_birth' => '2002-08-12',
        ])->assertCreated()->assertJsonPath('data.name', 'Aarav Shrestha');

        $id = $create->json('data.id');

        // 200 Show
        $this->getJson("/api/students/{$id}")->assertOk()
            ->assertJsonPath('data.email', 'aarav@example.com')
            ->assertJsonStructure(['data' => ['id', 'name', 'email', 'phone', 'address', 'date_of_birth', 'age']]);

        // 404 Missing
        $this->getJson('/api/students/9999')->assertNotFound();

        // 200 Update
        $this->putJson("/api/students/{$id}", [
            'name' => 'Aarav K. Shrestha',
            'email' => 'aarav@example.com',
            'phone' => '9801113333',
            'address' => 'Lalitpur',
            'date_of_birth' => '2002-08-12',
        ])->assertOk()->assertJsonPath('data.name', 'Aarav K. Shrestha');

        // 204 Delete
        $this->deleteJson("/api/students/{$id}")->assertNoContent();
        $this->assertDatabaseCount('students', 0);
    }

    public function test_courses_rest_api_crud(): void
    {
        $create = $this->postJson('/api/courses', [
            'name' => 'Full Stack Laravel',
            'description' => 'End-to-end Laravel training',
            'duration' => 12,
            'fee' => 18000,
            'difficulty' => 'Medium',
            'is_active' => true,
        ])->assertCreated()->assertJsonPath('data.name', 'Full Stack Laravel');

        $id = $create->json('data.id');

        $this->getJson('/api/courses')->assertOk()->assertJsonCount(1, 'data');
        $this->getJson("/api/courses/{$id}")->assertOk()->assertJsonPath('data.difficulty', 'Medium');
        $this->putJson("/api/courses/{$id}", [
            'name' => 'Advanced Laravel APIs',
            'description' => 'REST API mastery',
            'duration' => 10,
            'fee' => 22000,
            'difficulty' => 'Hard',
            'is_active' => false,
        ])->assertOk()->assertJsonPath('data.is_active', false);

        $this->deleteJson("/api/courses/{$id}")->assertNoContent();
        $this->assertDatabaseCount('courses', 0);
    }
}
