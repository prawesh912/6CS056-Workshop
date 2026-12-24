<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Workshop4AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_protected_routes(): void
    {
        $this->get('/courses')->assertRedirect('/login');
        $this->get('/students')->assertRedirect('/login');
        $this->get('/courses/create')->assertRedirect('/login');
    }

    public function test_register_defaults_to_user_role_and_hashes_password(): void
    {
        $this->post('/register', [
            'name' => 'Test User',
            'email' => 'user@example.com',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
            'role' => 'admin', // attempted privilege escalation
        ])->assertRedirect(route('courses.index'));

        $user = User::where('email', 'user@example.com')->firstOrFail();
        $this->assertSame('user', $user->role);
        $this->assertNotSame('Password123', $user->password);
        $this->assertTrue(Hash::check('Password123', $user->password));
    }

    public function test_owner_isolation_and_admin_access(): void
    {
        $this->seed(AdminSeeder::class);
        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $userA = User::factory()->create(['email' => 'a@example.com']);
        $userB = User::factory()->create(['email' => 'b@example.com']);

        // User A creates a course (spoofed user_id ignored)
        $this->actingAs($userA)->post(route('courses.store'), [
            'name' => 'User A Course',
            'duration' => 6,
            'fee' => 5000,
            'difficulty' => 'Easy',
            'is_active' => 1,
            'user_id' => $userB->id,
        ])->assertRedirect(route('courses.index'));

        $course = Course::firstOrFail();
        $this->assertSame($userA->id, $course->user_id);

        // User B cannot view/edit/delete User A's course
        $this->actingAs($userB)->get(route('courses.show', $course))->assertForbidden();
        $this->actingAs($userB)->get(route('courses.edit', $course))->assertForbidden();
        $this->actingAs($userB)->delete(route('courses.destroy', $course))->assertForbidden();

        // Admin can view, edit, delete User A's course
        $this->actingAs($admin)->get(route('courses.show', $course))->assertOk();
        $this->actingAs($admin)->get(route('courses.edit', $course))->assertOk();
        $this->actingAs($admin)->delete(route('courses.destroy', $course))->assertRedirect(route('courses.index'));
    }

    public function test_login_logout_flow(): void
    {
        $this->seed(AdminSeeder::class);
        $this->post('/login', ['email' => 'admin@example.com', 'password' => 'wrong'])
            ->assertSessionHasErrors('email');

        $this->post('/login', ['email' => 'admin@example.com', 'password' => 'Admin@123'])
            ->assertRedirect(route('courses.index'));

        $this->assertAuthenticated();
        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
    }
}
