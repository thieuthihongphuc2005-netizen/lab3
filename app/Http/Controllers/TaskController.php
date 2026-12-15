<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Lấy danh sách công việc
    public function index(Request $request)
    {
        $query = Task::query();

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        if ($request->filled('assignee')) {
            $query->where('assignee', $request->query('assignee'));
        }

        return response()->json(
            $query->orderByDesc('id')->get()
        );
    }

    // Thêm công việc
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assignee' => 'nullable|string|max:255',
            'status' => 'sometimes|required|in:todo,in_progress,completed',
            'due_date' => 'nullable|date'
        ]);

        $task = Task::create($validated);

        return response()->json($task, 201);
    }

    // Xem chi tiết
    public function show(string $id)
    {
        $task = Task::findOrFail($id);

        return response()->json($task);
    }

    // Cập nhật công việc
    public function update(Request $request, string $id)
    {
        $task = Task::findOrFail($id);

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|nullable|string',
            'assignee' => 'sometimes|nullable|string|max:255',
            'status' => 'sometimes|required|in:todo,in_progress,completed',
            'due_date' => 'sometimes|nullable|date'
        ]);

        $task->update($validated);

        return response()->json($task);
    }

    // Xóa công việc
    public function destroy(string $id)
    {
        $task = Task::findOrFail($id);

        $task->delete();

        return response()->noContent();
    }
}

