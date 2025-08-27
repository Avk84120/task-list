<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    
    // public function index()
    // {
    //     $tasks = Task::where('user_id', Auth::id())->get();
    //     return view('tasks.index', compact('tasks'));
    // }

    public function index(Request $request)
{
    $query = Task::where('user_id', Auth::id());

    // If search term exists, filter by title
    if ($request->has('search') && $request->search != '') {
        $query->where('title', 'LIKE', '%' . $request->search . '%');
    }

    $tasks = $query->latest()->get();

    return view('tasks.index', compact('tasks'));
}


    
    public function store(Request $request)
    {
        // validate only title
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        // insert into DB
        Task::create([
            'title'   => $request->title,
            'user_id' => Auth::id(), // automatically logged-in user
        ]);

        return redirect()->back()->with('success', 'Task saved successfully!');
    }

    
    public function show($id)
    {
        //
    }

   
    public function edit(Task $task)
    {
        $this->authorize('update', $task); // security: only owner can edit
        return view('tasks.edit', compact('task'));
    }

    
    public function update(Request $request, Task $task)
    {
        $this->authorize('update', $task);

        $request->validate(['title' => 'required|string|max:255']);
        $task->update(['title' => $request->title]);

        return redirect()->route('tasks.index')->with('success', 'Task updated successfully!');
    }

    
   public function destroy(Task $task)
    {
        $this->authorize('delete', $task);
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully!');
    }
}
