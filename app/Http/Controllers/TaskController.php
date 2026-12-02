<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function home()
    {
        $pendingCount = Task::where('status', 'pending')->count();
        $completedCount = Task::where('status', 'completed')->count();
        return view('home', compact('pendingCount', 'completedCount'));
    }

    public function index()
    {
        $tasks = Task::where('status', 'pending')
                     ->orderBy('due_date', 'asc')
                     ->orderBy('due_time', 'asc')
                     ->get();
        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'required|date',
            'due_time' => 'required',
        ]);

        Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'due_date' => $request->due_date,
            'due_time' => $request->due_time,
            'status' => 'pending',
        ]);

        return redirect()->route('tasks.index')->with('success', 'Task added successfully!');
    }

    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'required|date',
            'due_time' => 'required',
        ]);

        $task->update($request->only(['title', 'description', 'due_date', 'due_time']));

        return redirect()->route('tasks.index')->with('success', 'Task updated successfully!');
    }

    public function complete(Task $task)
    {
        $task->update(['status' => 'completed']);
        return redirect()->route('tasks.index')->with('success', 'Task marked as completed!');
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->back()->with('success', 'Task deleted successfully!');
    }

    public function timer()
    {
        return view('timer');
    }

    public function history()
    {
        $completedTasks = Task::where('status', 'completed')
                              ->orderBy('updated_at', 'desc')
                              ->get();
        return view('history', compact('completedTasks'));
    }
}