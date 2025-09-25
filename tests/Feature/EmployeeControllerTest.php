<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\Position;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EmployeeControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_get_employees(): void
    {
        Employee::factory()->count(3)->create();

        $response = $this->getJson('/api/employees');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'data' => [
                    '*' => [
                        'id',
                        'first_name',
                        'last_name',
                        'phone_number',
                        'email',
                        'position_id',
                        'position_title',
                        'gender',
                        'birth_date',
                        'hire_date',
                        'user_id',
                        'photo',
                        'photo_original',
                    ]
                ]
            ]);
    }

    public function test_store_employee(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $position = Position::factory()->create();

        $this->actingAs($user);

        $data = [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'phone_number' => '123456789',
            'email' => 'john.doe@example.com',
            'position_id' => $position->id,
            'gender' => 'male',
            'birth_date' => '1990-01-01',
            'hire_date' => '2023-01-01',
            'photo' => UploadedFile::fake()->image('photo.jpg'),
        ];

        $response = $this->postJson('/api/employees', $data);

        $response->assertStatus(201)
            ->assertJson([
                'status' => 'success',
                'message' => 'Employee created successfully',
            ]);

        Storage::disk('public')->assertExists('media/employees/' . $response->json('data.photo'));
    }

    public function test_update_employee(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $employee = Employee::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user);

        $data = [
            'first_name' => 'Jane',
            'last_name' => 'Smith',
            'photo' => UploadedFile::fake()->image('new_photo.jpg'),
        ];

        $response = $this->putJson("/api/employees/{$employee->id}", $data);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'message' => 'Employee updated successfully',
            ]);

        Storage::disk('public')->assertExists('media/employees/' . $response->json('data.photo'));
    }

    public function test_delete_employees(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $employee = Employee::factory()->create(['user_id' => $user->id, 'photo' => 'media/employees/photo.jpg']);

        $this->actingAs($user);

        $data = [
            'employeeIds' => [$employee->id],
            'employeePhotos' => [$employee->photo],
        ];

        $response = $this->deleteJson('/api/employees', $data);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'message' => 'Employees deleted successfully',
            ]);

        Storage::disk('public')->assertMissing('media/employees/photo.jpg');
    }
}
