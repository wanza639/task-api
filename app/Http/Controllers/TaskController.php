<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use Illuminate\Validation\Rule;

class TaskController extends Controller
{
    // CREATE TASK
    public function store(Request $request)
    {
        $request->validate([
            'title' => [
                'required',
                Rule::unique('tasks')->where(fn($q) =>
                    $q->where('due_date', $request->due_date)
                )
            ],
            'due_date' => ['required', 'date', 'after_or_equal:today'],
            'priority' => ['required', Rule::in(['low','medium','high'])],
        ]);

        $task = Task::create([
            'title' => $request->title,
            'due_date' => $request->due_date,
            'priority' => $request->priority,
            'status' => 'pending'
        ]);

        return response()->json([
            ...$task->toArray(),
            'next_status' => $task->nextStatus()
        ], 201);
    }

    // LIST TASKS
    public function index(Request $request)
    {
        $query = Task::query();

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $tasks = $query
            ->orderByRaw("FIELD(priority, 'high','medium','low')")
            ->orderBy('due_date', 'asc')
            ->get();

        if ($tasks->isEmpty()) {
            return response()->json([
                'message' => 'No tasks found'
            ], 404);
        }

        return response()->json($tasks);
    }

    // UPDATE STATUS
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => ['required', Rule::in(['pending','in_progress','done'])]
        ]);

        $task = Task::findOrFail($id);

        if (!$task->canTransitionTo($request->status)) {
            return response()->json([
                'error' => 'Invalid status transition'
            ], 400);
        }

        $task->update(['status' => $request->status]);

        return response()->json([
            ...$task->toArray(),
            'next_status' => $task->nextStatus()
        ]);
    }

    // DELETE TASK
    public function destroy($id)
    {
        $task = Task::findOrFail($id);

        if ($task->status !== 'done') {
            return response()->json([
                'error' => 'Only done tasks can be deleted'
            ], 403);
        }

        $task->delete();

        return response()->json([
            'message' => 'Task deleted successfully'
        ]);
    }

    // REPORT
    public function report(Request $request)
    {
        $request->validate([
            'date' => ['required', 'date']
        ]);

        $tasks = Task::whereDate('due_date', $request->date)->get();

        $summary = [
            'high' => ['pending'=>0,'in_progress'=>0,'done'=>0],
            'medium' => ['pending'=>0,'in_progress'=>0,'done'=>0],
            'low' => ['pending'=>0,'in_progress'=>0,'done'=>0],
        ];

        foreach ($tasks as $task) {
            $summary[$task->priority][$task->status]++;
        }

        return response()->json([
            'date' => $request->date,
            'summary' => $summary
        ]);
    }
}