<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_task(): void
    {
        $project = Project::factory()->create();

        $data = [
            'title' => 'Nova Tarefa',
            'project_id' => $project->id,
            'difficulty' => 'media',
        ];

        $response = $this->postJson('/api/tasks', $data);

        $response->assertStatus(201)
            ->assertJsonFragment(['title' => 'Nova Tarefa']);

        $this->assertDatabaseHas('tasks', $data);
    }

    public function test_can_toggle_task(): void
    {
        $task = Task::factory()->create(['completed' => false]);

        $response = $this->patchJson("/api/tasks/{$task->id}/toggle");

        $response->assertStatus(200)
            ->assertJson(['completed' => true]);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'completed' => true,
        ]);
    }

    public function test_can_delete_task(): void
    {
        $task = Task::factory()->create();

        $response = $this->deleteJson("/api/tasks/{$task->id}");

        $response->assertStatus(200);

        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    public function test_task_requires_valid_difficulty(): void
    {
        $project = Project::factory()->create();

        $data = [
            'title' => 'Nova Tarefa',
            'project_id' => $project->id,
            'difficulty' => 'invalida',
        ];

        $response = $this->postJson('/api/tasks', $data);

        $response->assertStatus(422);
    }
}






