<?php

namespace Tests\Unit;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectProgressTest extends TestCase
{
    use RefreshDatabase;

    public function test_progress_calculation_with_different_difficulties(): void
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

        $progress = $project->progress;
        $expectedProgress = (5 / 17) * 100;
        
        $this->assertEqualsWithDelta($expectedProgress, $progress, 0.01);
    }

    public function test_progress_calculation_all_completed(): void
    {
        $project = Project::factory()->create();

        Task::factory()->create([
            'project_id' => $project->id,
            'difficulty' => 'baixa',
            'completed' => true,
        ]);
        
        Task::factory()->create([
            'project_id' => $project->id,
            'difficulty' => 'alta',
            'completed' => true,
        ]);

        $this->assertEquals(100.0, $project->progress);
    }

    public function test_progress_calculation_none_completed(): void
    {
        $project = Project::factory()->create();

        Task::factory()->create([
            'project_id' => $project->id,
            'difficulty' => 'media',
            'completed' => false,
        ]);

        $this->assertEquals(0.0, $project->progress);
    }

    public function test_progress_calculation_empty_project(): void
    {
        $project = Project::factory()->create();

        $this->assertEquals(0.0, $project->progress);
    }

    public function test_progress_calculation_effort_points(): void
    {
        $project = Project::factory()->create();
        
        Task::factory()->count(3)->create([
            'project_id' => $project->id,
            'difficulty' => 'baixa',
            'completed' => true,
        ]);
        
        Task::factory()->count(2)->create([
            'project_id' => $project->id,
            'difficulty' => 'media',
            'completed' => true,
        ]);
        
        Task::factory()->create([
            'project_id' => $project->id,
            'difficulty' => 'alta',
            'completed' => false,
        ]);

        $progress = $project->progress;
        $expectedProgress = (11 / 23) * 100;
        
        $this->assertEqualsWithDelta($expectedProgress, $progress, 0.01);
    }
}

