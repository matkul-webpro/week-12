<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_task_crud_routes(): void
    {
        $task = Task::create([
            'name' => 'Test Task',
            'description' => 'Deskripsi test',
            'status' => 'pending',
        ]);

        $this->get('/')->assertRedirect('/login');
        $this->post('/tasks', ['name' => 'A', 'description' => 'B'])->assertRedirect('/login');
        $this->get("/tasks/{$task->id}/edit")->assertRedirect('/login');
        $this->put("/tasks/{$task->id}", ['name' => 'A', 'description' => 'B', 'status' => 'completed'])->assertRedirect('/login');
        $this->delete("/tasks/{$task->id}")->assertRedirect('/login');
    }

    public function test_authenticated_user_can_perform_full_crud_and_validation(): void
    {
        $user = User::factory()->create();

        // 1. Read empty state
        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertSee('Belum ada tugas.');

        // 2. Validation check (empty input)
        $this->actingAs($user)
            ->post('/tasks', ['name' => '', 'description' => ''])
            ->assertSessionHasErrors(['name', 'description']);

        // 3. Create task
        $this->actingAs($user)
            ->post('/tasks', [
                'name' => 'Kerjakan TP',
                'description' => 'Buat fitur CRUD.',
            ])
            ->assertRedirect('/')
            ->assertSessionHas('success', 'Tugas berhasil ditambahkan.');

        $this->assertDatabaseHas('tasks', [
            'name' => 'Kerjakan TP',
            'description' => 'Buat fitur CRUD.',
            'status' => 'pending',
        ]);

        $task = Task::firstOrFail();

        // 4. Edit page
        $this->actingAs($user)
            ->get("/tasks/{$task->id}/edit")
            ->assertOk()
            ->assertSee('Edit Tugas')
            ->assertSee('Kerjakan TP');

        // 5. Update task
        $this->actingAs($user)
            ->put("/tasks/{$task->id}", [
                'name' => 'Kerjakan TP',
                'description' => 'Buat fitur CRUD.',
                'status' => 'completed',
            ])
            ->assertRedirect('/')
            ->assertSessionHas('success', 'Tugas berhasil diperbarui.');

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'status' => 'completed',
        ]);

        // 6. Delete task
        $this->actingAs($user)
            ->delete("/tasks/{$task->id}")
            ->assertRedirect('/')
            ->assertSessionHas('success', 'Tugas berhasil dihapus.');

        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }
}
