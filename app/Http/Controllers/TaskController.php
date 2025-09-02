<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Получить все задачи
    public function index()
    {
        return Task::all();
    }

    // Создать новую задачу
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|in:pending,done',
        ]);

        $task = Task::create($validated);

        return response()->json($task, 201);
    }

    // Получить одну задачу
    public function show($id)
    {
        $task = Task::findOrFail($id);
        return $task;
    }

    // Обновить задачу
    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|in:pending,done',
        ]);

        $task->update($validated);

        return response()->json($task);
    }

    // Удалить задачу
    public function destroy($id)
    {
        $task = Task::findOrFail($id);
        $task->delete();

        return response()->json(null, 204);
    }
}
