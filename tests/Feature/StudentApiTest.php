<?php

use App\Models\Student;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

it('lists students', function (): void {
    Sanctum::actingAs(User::factory()->create());

    Student::factory()->count(3)->create();

    $response = $this->getJson('/api/students');

    $response->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonCount(3, 'data');
});

it('creates a student', function (): void {
    Sanctum::actingAs(User::factory()->create());

    $response = $this->postJson('/api/students', [
        'name' => 'Ayesha Khan',
        'email' => 'ayesha@example.com',
        'roll_number' => 'RN-1001',
        'phone' => '03001234567',
        'date_of_birth' => '2002-07-12',
        'address' => 'Lahore, Pakistan',
    ]);

    $response->assertCreated()
        ->assertJsonPath('data.email', 'ayesha@example.com');

    $this->assertDatabaseHas('students', [
        'email' => 'ayesha@example.com',
    ]);
});

it('updates a student', function (): void {
    Sanctum::actingAs(User::factory()->create());

    $student = Student::factory()->create();

    $response = $this->putJson("/api/students/{$student->id}", [
        'name' => 'Updated Name',
        'email' => $student->email,
        'roll_number' => $student->roll_number,
        'phone' => $student->phone,
        'date_of_birth' => optional($student->date_of_birth)->format('Y-m-d'),
        'address' => 'Updated Address',
    ]);

    $response->assertOk()
        ->assertJsonPath('data.name', 'Updated Name');
});

it('deletes a student', function (): void {
    Sanctum::actingAs(User::factory()->create());

    $student = Student::factory()->create();

    $response = $this->deleteJson("/api/students/{$student->id}");

    $response->assertOk();
    $this->assertDatabaseMissing('students', ['id' => $student->id]);
});
