<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'project_id' => 'required|exists:projects,id',
            'difficulty' => 'required|in:baixa,media,alta',
        ]);

        $task = Task::create($validated);

        return response()->json([
            'id' => $task->id,
            'title' => $task->title,
            'completed' => $task->completed,
            'difficulty' => $task->difficulty,
            'project_id' => $task->project_id,
        ], 201);
    }

    public function toggle(Task $task): JsonResponse
    {
        $task->completed = !$task->completed;
        $task->save();

        return response()->json([
            'id' => $task->id,
            'title' => $task->title,
            'completed' => $task->completed,
            'difficulty' => $task->difficulty,
            'project_id' => $task->project_id,
        ]);
    }

    public function destroy(Task $task): JsonResponse
    {
        $task->delete();

        return response()->json(['message' => 'Task deleted successfully'], 200);
    }
}

