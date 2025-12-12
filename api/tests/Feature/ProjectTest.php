<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_projects(): void
    {
        Project::factory()->count(3)->create();

        $response = $this->getJson('/api/projects');

        $response->assertStatus(200)
            ->assertJsonCount(3);
    }

    public function test_can_create_project(): void
    {
        $data = ['name' => 'Novo Projeto'];

        $response = $this->postJson('/api/projects', $data);

        $response->assertStatus(201)
            ->assertJsonFragment(['name' => 'Novo Projeto']);

        $this->assertDatabaseHas('projects', $data);
    }

    public function test_can_get_project_with_progress(): void
    {
        $project = Project::factory()->create();
        
        Task::factory()->create([
            'project_id' => $project->id,
            'difficulty' => 'baixa',
            'completed' => true,
        ]);
        
        Task::factory()->create([
            'project_id' => $project->id,
            'difficulty' => 'media',
            'completed' => true,
        ]);
        
        Task::factory()->create([
            'project_id' => $project->id,
            'difficulty' => 'alta',
            'completed' => false,
        ]);

        $response = $this->getJson("/api/projects/{$project->id}");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'id',
                'name',
                'progress',
            'tasks',
        ]);

        $progress = $response->json('progress');
        $this->assertGreaterThan(0, $progress);
        $this->assertLessThanOrEqual(100, $progress);
    }

    public function test_project_without_tasks_has_zero_progress(): void
    {
        $project = Project::factory()->create();

        $response = $this->getJson("/api/projects/{$project->id}");

        $response->assertStatus(200)
            ->assertJson(['progress' => 0.0]);
    }
}

