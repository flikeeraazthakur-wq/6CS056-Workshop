<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkshopCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_crud_and_form_validation(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/')->assertRedirect(route('students.index'));
        $this->get(route('students.create'))
            ->assertOk()
            ->assertSee('name="_token"', false);

        $studentData = [
            'name' => 'Asha Patel',
            'email' => 'asha@example.test',
            'phone' => '555-0101',
            'address' => '12 King Street',
            'date_of_birth' => '2002-05-10',
        ];

        $this->post(route('students.store'), $studentData)
            ->assertRedirect(route('students.index'))
            ->assertSessionHas('success', 'Student Asha Patel created successfully!');

        $student = Student::query()->where('email', $studentData['email'])->firstOrFail();
        $this->assertDatabaseHas('students', ['id' => $student->id, 'name' => 'Asha Patel']);
        $this->get(route('students.index'))
            ->assertOk()
            ->assertViewMissing('students')
            ->assertSee('id="student-table-body"', false);
        $this->getJson(route('students.data'))
            ->assertOk()
            ->assertJsonFragment(['name' => 'Asha Patel']);
        $this->get(route('students.show', $student))->assertOk()->assertSee('12 King Street');
        $this->get(route('students.edit', $student))
            ->assertOk()
            ->assertSee('name="_token"', false)
            ->assertSee('name="_method" value="PUT"', false);

        $this->put(route('students.update', $student), [
            ...$studentData,
            'name' => 'Asha P.',
        ])->assertRedirect(route('students.show', $student))
            ->assertSessionHas('success', 'Student updated successfully!');

        $this->assertDatabaseHas('students', ['id' => $student->id, 'name' => 'Asha P.']);
        $this->delete(route('students.destroy', $student))
            ->assertRedirect(route('students.index'))
            ->assertSessionHas('success', 'Student deleted successfully!');
        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    public function test_student_duplicate_emails_and_old_input_are_validated(): void
    {
        $this->actingAs(User::factory()->create());

        $first = Student::create([
            'name' => 'First Student',
            'email' => 'first@example.test',
            'phone' => '555-0101',
        ]);
        $second = Student::create([
            'name' => 'Second Student',
            'email' => 'second@example.test',
            'phone' => '555-0102',
        ]);

        $this->from(route('students.create'))
            ->post(route('students.store'), [
                'name' => 'Duplicate Student',
                'email' => $first->email,
                'phone' => '555-0103',
            ])
            ->assertRedirect(route('students.create'))
            ->assertSessionHasErrors('email');

        $this->from(route('students.edit', $second))
            ->put(route('students.update', $second), [
                'name' => 'Second Student',
                'email' => $first->email,
                'phone' => '555-0102',
            ])
            ->assertRedirect(route('students.edit', $second))
            ->assertSessionHasErrors('email');

        $this->put(route('students.update', $second), [
            'name' => 'Second Student Updated',
            'email' => $second->email,
            'phone' => '555-0102',
        ])->assertRedirect(route('students.show', $second));

        $this->from(route('students.create'))
            ->followingRedirects()
            ->post(route('students.store'), ['name' => 'Retained Student'])
            ->assertOk()
            ->assertSee('Please correct the following errors:')
            ->assertSee('value="Retained Student"', false);
        $this->get('/students/999')->assertNotFound();
    }

    public function test_course_crud_and_validation(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('courses.create'))
            ->assertOk()
            ->assertSee('name="_token"', false);

        $courseData = [
            'name' => 'Web Development',
            'description' => 'Build web applications',
            'duration' => 12,
            'fee' => '499.50',
            'difficulty' => 'Medium',
            'is_active' => 1,
        ];

        $this->post(route('courses.store'), $courseData)
            ->assertRedirect(route('courses.index'))
            ->assertSessionHas('success', 'Course Web Development created successfully!');

        $course = Course::query()->where('name', $courseData['name'])->firstOrFail();
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'is_active' => 1]);
        $this->get(route('courses.index'))->assertOk()->assertSee('Web Development');
        $this->get(route('courses.show', $course))->assertOk()->assertSee('Build web applications');
        $this->get(route('courses.edit', $course))
            ->assertOk()
            ->assertSee('name="_token"', false)
            ->assertSee('name="_method" value="PUT"', false);

        $this->put(route('courses.update', $course), [
            ...$courseData,
            'name' => 'Advanced Web Development',
            'is_active' => 0,
        ])->assertRedirect(route('courses.show', $course));

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Advanced Web Development',
            'is_active' => 0,
        ]);
        $this->delete(route('courses.destroy', $course))
            ->assertRedirect(route('courses.index'));
        $this->assertDatabaseMissing('courses', ['id' => $course->id]);

        $this->from(route('courses.create'))
            ->post(route('courses.store'), [])
            ->assertRedirect(route('courses.create'))
            ->assertSessionHasErrors(['name', 'duration', 'fee', 'difficulty', 'is_active']);
    }
}
