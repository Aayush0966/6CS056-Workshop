<?php

namespace Tests\Feature;

use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_returns_courses_as_json(): void
    {
        $course = Course::create([
            'name' => 'Laravel Basics',
            'duration' => 6,
            'fee' => 99.50,
            'difficulty' => 'Easy',
        ]);

        $this->getJson('/api/courses')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment([
                'id' => $course->id,
                'name' => 'Laravel Basics',
            ]);
    }

    public function test_it_creates_a_course_and_returns_it_as_json(): void
    {
        $courseData = [
            'name' => 'Laravel Basics',
            'description' => 'An introduction to Laravel.',
            'duration' => 6,
            'fee' => 99.50,
            'difficulty' => 'Easy',
            'is_active' => true,
        ];

        $this->postJson('/api/courses', $courseData)
            ->assertCreated()
            ->assertJsonPath('name', 'Laravel Basics')
            ->assertJsonPath('difficulty', 'Easy');

        $this->assertDatabaseHas('courses', $courseData);
    }

    public function test_it_rejects_a_course_without_required_fields(): void
    {
        $this->postJson('/api/courses', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'duration', 'fee', 'difficulty'])
            ->assertJsonPath('errors.name.0', 'The name field is required.');

        $this->assertDatabaseCount('courses', 0);
    }

    public function test_it_returns_a_course_by_id(): void
    {
        $course = Course::create([
            'name' => 'Laravel Basics',
            'duration' => 6,
            'fee' => 99.50,
            'difficulty' => 'Easy',
        ]);

        $this->getJson("/api/courses/{$course->id}")
            ->assertOk()
            ->assertJsonPath('id', $course->id)
            ->assertJsonPath('name', 'Laravel Basics');
    }

    public function test_it_updates_a_course(): void
    {
        $course = Course::create([
            'name' => 'Laravel Basics',
            'duration' => 6,
            'fee' => 99.50,
            'difficulty' => 'Easy',
        ]);

        $this->putJson("/api/courses/{$course->id}", [
            'name' => 'Laravel Advanced',
            'duration' => 8,
            'fee' => 149.50,
            'difficulty' => 'Hard',
        ])
            ->assertOk()
            ->assertJsonPath('name', 'Laravel Advanced')
            ->assertJsonPath('difficulty', 'Hard');

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Laravel Advanced',
            'duration' => 8,
            'difficulty' => 'Hard',
        ]);
    }

    public function test_it_partially_updates_a_course(): void
    {
        $course = Course::create([
            'name' => 'Laravel Basics',
            'duration' => 6,
            'fee' => 99.50,
            'difficulty' => 'Easy',
        ]);

        $this->patchJson("/api/courses/{$course->id}", [
            'name' => 'Laravel Updated',
        ])
            ->assertOk()
            ->assertJsonPath('name', 'Laravel Updated')
            ->assertJsonPath('difficulty', 'Easy');

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Laravel Updated',
            'difficulty' => 'Easy',
        ]);
    }

    public function test_it_deletes_a_course(): void
    {
        $course = Course::create([
            'name' => 'Laravel Basics',
            'duration' => 6,
            'fee' => 99.50,
            'difficulty' => 'Easy',
        ]);

        $this->deleteJson("/api/courses/{$course->id}")
            ->assertNoContent();

        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }
}
