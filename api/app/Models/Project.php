<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function getProgressAttribute(): float
    {
        $tasks = $this->tasks;

        if ($tasks->isEmpty()) {
            return 0.0;
        }

        $effortPoints = [
            'baixa' => 1,
            'media' => 4,
            'alta' => 12,
        ];

        $totalEffort = 0;
        $completedEffort = 0;

        foreach ($tasks as $task) {
            $effort = $effortPoints[$task->difficulty] ?? 0;
            $totalEffort += $effort;

            if ($task->completed) {
                $completedEffort += $effort;
            }
        }

        if ($totalEffort === 0) {
            return 0.0;
        }

        return round(($completedEffort / $totalEffort) * 100, 2);
    }
}

