<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(): JsonResponse
    {
        $projects = Project::with('tasks')->get()->map(function ($project) {
            return [
                'id' => $project->id,
                'name' => $project->name,
                'progress' => $project->progress,
                'tasks' => $project->tasks->map(function ($task) {
                    return [
                        'id' => $task->id,
                        'title' => $task->title,
                        'completed' => $task->completed,
                        'difficulty' => $task->difficulty,
                    ];
                }),
            ];
        });

        return response()->json($projects);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $project = Project::create($validated);

        return response()->json([
            'id' => $project->id,
            'name' => $project->name,
            'progress' => $project->progress,
        ], 201);
    }

    public function show(Project $project): JsonResponse
    {
        $project->load('tasks');

        return response()->json([
            'id' => $project->id,
            'name' => $project->name,
            'progress' => $project->progress,
            'tasks' => $project->tasks->map(function ($task) {
                return [
                    'id' => $task->id,
                    'title' => $task->title,
                    'completed' => $task->completed,
                    'difficulty' => $task->difficulty,
                    'project_id' => $task->project_id,
                ];
            }),
        ]);
    }

    public function destroy(Project $project): JsonResponse
    {
        $project->delete();

        return response()->json(['message' => 'Project deleted successfully'], 200);
    }
}

