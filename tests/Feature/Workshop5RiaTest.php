<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Workshop5RiaTest extends TestCase
{
    use RefreshDatabase;

    public function test_course_search_respects_authorization(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $user = User::factory()->create();
        $user->courses()->create([
            'name' => 'Private User Course',
            'duration' => 5,
            'fee' => 5000,
            'difficulty' => 'Easy',
            'is_active' => true,
        ]);

        // Normal user sees only own course
        $this->actingAs($user)->getJson('/courses/search?search=Laravel')
            ->assertOk()->assertJsonCount(0);
        $this->actingAs($user)->getJson('/courses/search?search=Private')
            ->assertOk()->assertJsonCount(1);

        // Admin sees matching courses across all users
        $this->actingAs($admin)->getJson('/courses/search?search=Laravel')
            ->assertOk()->assertJsonCount(2);
    }

    public function test_student_index_returns_shell_and_data_paginates(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        // Initial view does not render seeded student names directly
        $this->actingAs($admin)->get('/students')
            ->assertOk()
            ->assertDontSee('student1@institute.edu.np')
            ->assertSee('student-table-body');

        // Page 1 returns 10 of 35 => last_page = 4
        $this->actingAs($admin)->getJson('/students/data?page=1')
            ->assertOk()
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 4)
            ->assertJsonPath('total', 35)
            ->assertJsonCount(10, 'students');

        // Page 4 returns remaining 5
        $this->actingAs($admin)->getJson('/students/data?page=4')
            ->assertOk()
            ->assertJsonPath('current_page', 4)
            ->assertJsonCount(5, 'students');

        // Search filters accurately
        $this->actingAs($admin)->getJson('/students/data?search=student12&page=1')
            ->assertOk()
            ->assertJsonPath('total', 1)
            ->assertJsonPath('students.0.email', 'student12@institute.edu.np');
    }
}
