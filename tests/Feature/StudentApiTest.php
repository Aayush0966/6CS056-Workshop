<?php

namespace Tests\Feature;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_returns_students_as_json(): void
    {
        $student = Student::create([
            'name' => 'Taylor Student',
            'email' => 'taylor@example.com',
            'phone' => '555-0100',
            'address' => '1 Main Street',
            'date_of_birth' => '2000-01-01',
        ]);

        $this->getJson('/api/students')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment([
                'id' => $student->id,
                'name' => 'Taylor Student',
                'email' => 'taylor@example.com',
            ]);
    }

    public function test_it_creates_a_student_and_returns_it_as_json(): void
    {
        $studentData = [
            'name' => 'Jordan Student',
            'email' => 'jordan@example.com',
            'phone' => '555-0101',
            'address' => '2 Main Street',
            'date_of_birth' => '2001-02-03',
        ];

        $response = $this->postJson('/api/students', $studentData);

        $response->assertCreated()
            ->assertJsonPath('name', 'Jordan Student')
            ->assertJsonPath('email', 'jordan@example.com');

        $this->assertDatabaseHas('students', $studentData);
    }

    public function test_it_rejects_a_student_without_required_fields(): void
    {
        $response = $this->postJson('/api/students', []);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'phone'])
            ->assertJsonPath('errors.name.0', 'The name field is required.');

        $this->assertDatabaseCount('students', 0);
    }

    public function test_it_returns_a_student_by_id(): void
    {
        $student = Student::create([
            'name' => 'Taylor Student',
            'email' => 'taylor@example.com',
            'phone' => '555-0100',
        ]);

        $this->getJson("/api/students/{$student->id}")
            ->assertOk()
            ->assertJsonPath('id', $student->id)
            ->assertJsonPath('name', 'Taylor Student');
    }

    public function test_it_updates_a_student(): void
    {
        $student = Student::create([
            'name' => 'Taylor Student',
            'email' => 'taylor@example.com',
            'phone' => '555-0100',
        ]);

        $this->putJson("/api/students/{$student->id}", [
            'name' => 'Taylor Updated',
            'email' => 'taylor@example.com',
            'phone' => '555-0199',
        ])
            ->assertOk()
            ->assertJsonPath('name', 'Taylor Updated')
            ->assertJsonPath('phone', '555-0199');

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'name' => 'Taylor Updated',
            'phone' => '555-0199',
        ]);
    }

    public function test_it_partially_updates_a_student(): void
    {
        $student = Student::create([
            'name' => 'Taylor Student',
            'email' => 'taylor@example.com',
            'phone' => '555-0100',
        ]);

        $this->patchJson("/api/students/{$student->id}", [
            'name' => 'Taylor Updated',
        ])
            ->assertOk()
            ->assertJsonPath('name', 'Taylor Updated')
            ->assertJsonPath('email', 'taylor@example.com');

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'name' => 'Taylor Updated',
            'email' => 'taylor@example.com',
        ]);
    }

    public function test_it_deletes_a_student(): void
    {
        $student = Student::create([
            'name' => 'Taylor Student',
            'email' => 'taylor@example.com',
            'phone' => '555-0100',
        ]);

        $this->deleteJson("/api/students/{$student->id}")
            ->assertNoContent();

        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }
}
