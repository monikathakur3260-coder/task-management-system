<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;

class TaskCrudTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test complete Task CRUD functionality.
     */
    public function test_task_crud_operations(): void
    {
          $user = User::factory()->create();

       $this->actingAs($user);

        // 1. CREATE TASK
        $response = $this->post(route('tasks.store'), [
            'title' => 'Complete Laravel Week 1',
            'description' => 'Implement Task Management System CRUD.',
            'status' => 'pending',
            'priority' => 'medium',
        ]);

        $response->assertRedirect(route('tasks.index'));

        $this->assertDatabaseHas('tasks', [
            'title' => 'Complete Laravel Week 1',
            'status' => 'pending',
        ]);

        // Get the created task
        $task = Task::where(
            'title',
            'Complete Laravel Week 1'
        )->firstOrFail();

        // 2. READ ALL TASKS
        $response = $this->get(route('tasks.index'));

        $response->assertStatus(200);
        $response->assertSee('Complete Laravel Week 1');

        // 3. READ SINGLE TASK
        $response = $this->get(route('tasks.show', $task));

        $response->assertStatus(200);
        $response->assertSee('Complete Laravel Week 1');

        // 4. EDIT TASK
        $response = $this->get(route('tasks.edit', $task));

        $response->assertStatus(200);

        // 5. UPDATE TASK
        $response = $this->put(route('tasks.update', $task), [
            'title' => 'Complete Laravel Week 1 Updated',
            'description' => 'CRUD functionality tested successfully.',
            'status' => 'in_progress',
            'priority' => 'medium',
        ]);

        $response->assertRedirect(route('tasks.index'));
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Complete Laravel Week 1 Updated',
            'status' => 'in_progress',
            'priority' => 'medium',
        ]);

        // 6. DELETE TASK
        $response = $this->delete(
            route('tasks.destroy', $task)
        );

        $response->assertRedirect(route('tasks.index'));

        $this->assertDatabaseMissing('tasks', [
            'id' => $task->id,
        ]);
    }
}

