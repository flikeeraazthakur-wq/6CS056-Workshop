<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationAndAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_a_hashed_password_user_role_and_logs_in(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'New Staff',
            'email' => 'staff@example.test',
            'password' => 'StrongPass123',
            'password_confirmation' => 'StrongPass123',
            'role' => 'admin',
        ]);

        $response->assertRedirect(route('courses.index'));

        $user = User::where('email', 'staff@example.test')->firstOrFail();
        $this->assertSame('New Staff', $user->name);
        $this->assertSame('user', $user->role);
        $this->assertTrue(Hash::check('StrongPass123', $user->password));
        $this->assertAuthenticatedAs($user);
    }

    public function test_registration_rejects_duplicate_invalid_and_mismatched_input(): void
    {
        User::factory()->create(['email' => 'existing@example.test']);

        $this->from(route('register'))
            ->post(route('register'), [
                'name' => '',
                'email' => 'not-an-email',
                'password' => 'password',
                'password_confirmation' => 'different',
            ])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors(['name', 'email', 'password']);

        $this->from(route('register'))
            ->post(route('register'), [
                'name' => 'Duplicate',
                'email' => 'existing@example.test',
                'password' => 'StrongPass123',
                'password_confirmation' => 'StrongPass123',
            ])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors('email');
    }

    public function test_login_succeeds_and_regenerates_the_session(): void
    {
        $user = User::factory()->create([
            'email' => 'login@example.test',
            'password' => 'StrongPass123',
        ]);
        $oldSessionId = session()->getId();

        $this->post(route('login'), [
            'email' => 'login@example.test',
            'password' => 'StrongPass123',
        ])
            ->assertRedirect(route('courses.index'));

        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($oldSessionId, session()->getId());
    }

    public function test_login_rejects_invalid_credentials(): void
    {
        $this->from(route('login'))
            ->post(route('login'), [
                'email' => 'missing@example.test',
                'password' => 'wrong-password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_unauthenticated_users_cannot_access_courses_or_students(): void
    {
        $this->get(route('courses.index'))->assertRedirect(route('login'));
        $this->get(route('courses.create'))->assertRedirect(route('login'));
        $this->get(route('students.index'))->assertRedirect(route('login'));
        $this->get(route('students.create'))->assertRedirect(route('login'));
    }

    public function test_logout_invalidates_the_session_and_requires_authentication_again(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
        $this->get(route('courses.index'))->assertRedirect(route('login'));
    }

    public function test_regular_user_can_only_view_own_courses(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $ownCourse = $owner->courses()->create($this->courseData('Owner Course'));
        $otherCourse = $otherUser->courses()->create($this->courseData('Other Course'));

        $this->actingAs($owner)
            ->get(route('courses.index'))
            ->assertOk()
            ->assertSee('Owner Course')
            ->assertDontSee('Other Course');

        $this->assertSame($owner->id, $ownCourse->user_id);
        $this->assertNotSame($owner->id, $otherCourse->user_id);
    }

    public function test_regular_user_is_forbidden_from_other_users_course_operations(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $course = $owner->courses()->create($this->courseData('Private Course'));

        $this->actingAs($otherUser);

        $this->get(route('courses.show', $course))->assertForbidden();
        $this->get(route('courses.edit', $course))->assertForbidden();
        $this->put(route('courses.update', $course), $this->courseData('Changed Course'))->assertForbidden();
        $this->delete(route('courses.destroy', $course))->assertForbidden();
        $this->assertModelExists($course);
    }

    public function test_admin_can_manage_courses_owned_by_every_user(): void
    {
        $owner = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);
        $course = $owner->courses()->create($this->courseData('Admin Visible Course'));

        $this->actingAs($admin);

        $this->get(route('courses.index'))
            ->assertOk()
            ->assertSee('Admin Visible Course');
        $this->get(route('courses.show', $course))->assertOk();
        $this->get(route('courses.edit', $course))->assertOk();
        $this->put(route('courses.update', $course), $this->courseData('Admin Updated Course'))
            ->assertRedirect(route('courses.show', $course));
        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Admin Updated Course',
        ]);
    }

    private function courseData(string $name): array
    {
        return [
            'name' => $name,
            'description' => 'Course description',
            'duration' => 12,
            'fee' => '499.50',
            'difficulty' => 'Medium',
            'is_active' => true,
        ];
    }
}
