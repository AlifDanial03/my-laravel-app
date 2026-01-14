<?php

namespace App\Http\Controllers;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
{
    // Get the currently logged-in user
    $user = Auth::user();
    
    // Get ONLY that user's tasks
    $tasks = $user->tasks; 
    
    // Send the tasks to the view
    return view('tasks.index', ['tasks' => $tasks]);
}

// 1. Show the form
public function create()
{
    return view('tasks.create');
}

// 2. Save the task to the database
public function store(Request $request)
{
    // Validate the data (make sure it's not empty)
    $data = $request->validate([
        'name' => 'required|max:255',
    ]);

    // Create the task for the CURRENT user
    $request->user()->tasks()->create($data);

    // Go back to the list
    return redirect()->route('tasks.index');
}
// 3. Delete the task
public function destroy(Task $task)
{
    // Security check: Make sure the logged-in user owns this task
    if ($task->user_id !== Auth::id()) {
        abort(403); // Stop unauthorized access
    }

    $task->delete();

    return redirect()->route('tasks.index');
}
// 4. Show the edit form with the old data
public function edit(Task $task)
{
    // Security Check
    if ($task->user_id !== Auth::id()) {
        abort(403);
    }
    return view('tasks.edit', ['task' => $task]);
}

// 5. Update the data in the database
public function update(Request $request, Task $task)
{
    // Security Check
    if ($task->user_id !== Auth::id()) {
        abort(403);
    }

    // Validate
    $data = $request->validate([
        'name' => 'required|max:255',
    ]);

    // Update
    $task->update($data);

    return redirect()->route('tasks.index');
}
}
