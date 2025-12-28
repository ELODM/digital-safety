<?php

namespace App\Observers;

use App\Models\Task;
use App\Models\TaskProgressHistory;
use Illuminate\Support\Facades\Auth;
class TaskObserver
{
    /**
     * Handle the Task "created" event.
     */
    public function created(Task $task): void
    {
        //
    }

    /**
     * Handle the Task "updated" event.
     */
    public function updated(Task $task)
    {
        // Si le statut a changé
        if ($task->isDirty('status')) {
            TaskProgressHistory::create([
                'task_id' => $task->id,
                'user_id' => Auth::id(),
                'emergency_id' => optional($task->projet)->emergency_id,
                'status' => $task->status,
                'comment' => 'Statut mis à jour automatiquement à : ' . $task->status,
                'changed_at' => now(),
            ]);
        }
    }

    /**
     * Handle the Task "deleted" event.
     */
    public function deleted(Task $task): void
    {
        //
    }

    /**
     * Handle the Task "restored" event.
     */
    public function restored(Task $task): void
    {
        //
    }

    /**
     * Handle the Task "force deleted" event.
     */
    public function forceDeleted(Task $task): void
    {
        //
    }
}
