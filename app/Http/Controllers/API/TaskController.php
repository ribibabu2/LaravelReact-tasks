<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::where('user_id', 6)->orderBy('created_at','desc')->get();
        return response()->json($tasks);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
            'status' => 'nullable|in:todo,in_progress,done',
            'due_date' => 'nullable|date',
        ]);

        $data['user_id'] = auth()->id();
        $task = Task::create($data);

        return response()->json($task, 201);
    }

    public function show($id)
    {
        $task = Task::where('user_id', auth()->id())->findOrFail($id);
        return response()->json($task);
    }

    public function update(Request $request, $id)
    {
        $task = Task::where('user_id', auth()->id())->findOrFail($id);

        $data = $request->validate([
            'title' => 'sometimes|required|string',
            'description' => 'nullable|string',
            'status' => 'nullable|in:todo,in_progress,done',
            'due_date' => 'nullable|date',
        ]);

        $task->update($data);
        return response()->json($task);
    }

    public function destroy($id)
    {
        $task = Task::where('user_id', auth()->id())->findOrFail($id);
        $task->delete();
        return response()->json(['message' => 'Deleted']);
    }
}