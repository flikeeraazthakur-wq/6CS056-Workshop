<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchAndPaginationTest extends TestCase
{
    use RefreshDatabase;

    public function test_regular_users_search_only_their_courses_and_admins_search_all_courses(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);
        $owner->courses()->create($this->courseData('Laravel Basics'));
        $otherUser->courses()->create($this->courseData('Laravel Security'));

        $this->actingAs($owner)
            ->getJson(route('courses.search', ['search' => 'Laravel']))
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment(['name' => 'Laravel Basics'])
            ->assertJsonMissing(['name' => 'Laravel Security']);

        $this->actingAs($admin)
            ->getJson(route('courses.search', ['search' => 'Laravel']))
            ->assertOk()
            ->assertJsonCount(2);
    }

    public function test_course_search_returns_no_results_and_requires_authentication(): void
    {
        $user = User::factory()->create();
        $user->courses()->create($this->courseData('Laravel Basics'));

        $this->actingAs($user)
            ->getJson(route('courses.search', ['search' => 'missing']))
            ->assertOk()
            ->assertExactJson([]);

        auth()->logout();
        $this->get(route('courses.search', ['search' => 'Laravel']))
            ->assertRedirect(route('login'));
    }

    public function test_students_data_paginates_and_clamps_pages_to_available_results(): void
    {
        $user = User::factory()->create();
        $this->createStudents('Student', 11);

        $firstPage = $this->actingAs($user)
            ->getJson(route('students.data', ['page' => 1]));
        $firstPage->assertOk()
            ->assertJsonCount(10, 'students')
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 2);

        $this->getJson(route('students.data', ['page' => 2]))
            ->assertOk()
            ->assertJsonCount(1, 'students')
            ->assertJsonPath('current_page', 2)
            ->assertJsonPath('last_page', 2);

        $this->getJson(route('students.data', ['page' => 99]))
            ->assertOk()
            ->assertJsonPath('current_page', 2)
            ->assertJsonPath('last_page', 2);
    }

    public function test_student_search_filters_before_pagination_and_returns_empty_results(): void
    {
        $user = User::factory()->create();
        $this->createStudents('Searchable', 11);
        $this->createStudents('Unmatched', 1);

        $this->actingAs($user)
            ->getJson(route('students.data', ['search' => 'Searchable', 'page' => 2]))
            ->assertOk()
            ->assertJsonCount(1, 'students')
            ->assertJsonPath('current_page', 2)
            ->assertJsonPath('last_page', 2);

        $this->getJson(route('students.data', ['search' => 'not found']))
            ->assertOk()
            ->assertJsonCount(0, 'students')
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 1);
    }

    public function test_student_data_endpoint_requires_authentication_and_valid_page(): void
    {
        $this->get(route('students.data'))->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create())
            ->getJson(route('students.data', ['page' => 0]))
            ->assertUnprocessable()
            ->assertInvalid(['page']);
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

    private function createStudents(string $prefix, int $count): void
    {
        for ($number = 1; $number <= $count; $number++) {
            Student::create([
                'name' => "{$prefix} {$number}",
                'email' => strtolower($prefix).$number.'@example.test',
                'phone' => '555-'.str_pad((string) $number, 4, '0', STR_PAD_LEFT),
            ]);
        }
    }
}
