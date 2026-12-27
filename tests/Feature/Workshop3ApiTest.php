<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Workshop3ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_api_crud_and_validation(): void
    {
        $this->postJson('/api/students', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'phone']);

        $this->postJson('/api/students', [
            'name' => 'API Student',
            'email' => 'api.student@example.test',
            'phone' => '555-0101',
            'address' => 'API Address',
            'date_of_birth' => '2002-05-10',
        ])
            ->assertCreated()
            ->assertJsonPath('data.name', 'API Student')
            ->assertJsonPath('data.email', 'api.student@example.test');

        $student = Student::query()->where('email', 'api.student@example.test')->firstOrFail();

        $this->getJson('/api/students')
            ->assertOk()
            ->assertJsonFragment(['email' => 'api.student@example.test']);

        $this->getJson("/api/students/{$student->id}")
            ->assertOk()
            ->assertJsonPath('data.name', 'API Student');

        $this->putJson("/api/students/{$student->id}", [
            'name' => 'Updated API Student',
            'email' => 'api.student@example.test',
            'phone' => '555-0199',
            'address' => 'Updated Address',
            'date_of_birth' => '2002-05-10',
        ])
            ->assertOk()
            ->assertJsonPath('data.name', 'Updated API Student');

        $this->deleteJson("/api/students/{$student->id}")
            ->assertNoContent();

        $this->assertDatabaseMissing('students', ['id' => $student->id]);
        $this->getJson('/api/students/999999')->assertNotFound();
    }

    public function test_student_api_rejects_duplicate_email(): void
    {
        Student::create([
            'name' => 'Existing Student',
            'email' => 'duplicate@example.test',
            'phone' => '555-0101',
        ]);

        $this->postJson('/api/students', [
            'name' => 'Duplicate Student',
            'email' => 'duplicate@example.test',
            'phone' => '555-0102',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('email');
    }

    public function test_course_api_crud_and_validation(): void
    {
        $this->postJson('/api/courses', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'duration', 'fee', 'difficulty', 'is_active']);

        $this->postJson('/api/courses', [
            'name' => 'API Laravel Course',
            'description' => 'REST API training',
            'duration' => 10,
            'fee' => 499.50,
            'difficulty' => 'Medium',
            'is_active' => true,
        ])
            ->assertCreated()
            ->assertJsonPath('data.name', 'API Laravel Course')
            ->assertJsonPath('data.is_active', true);

        $course = Course::query()->where('name', 'API Laravel Course')->firstOrFail();

        $this->getJson('/api/courses')
            ->assertOk()
            ->assertJsonFragment(['name' => 'API Laravel Course']);

        $this->getJson("/api/courses/{$course->id}")
            ->assertOk()
            ->assertJsonPath('data.difficulty', 'Medium');

        $this->putJson("/api/courses/{$course->id}", [
            'name' => 'Updated API Laravel Course',
            'description' => 'Updated description',
            'duration' => 12,
            'fee' => 599.75,
            'difficulty' => 'Hard',
            'is_active' => false,
        ])
            ->assertOk()
            ->assertJsonPath('data.name', 'Updated API Laravel Course')
            ->assertJsonPath('data.is_active', false);

        $this->deleteJson("/api/courses/{$course->id}")
            ->assertNoContent();

        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
        $this->getJson('/api/courses/999999')->assertNotFound();
    }
}
