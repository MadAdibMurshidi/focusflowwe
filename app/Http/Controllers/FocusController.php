<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;
use App\Models\TimerLog;

class FocusController extends Controller
{
    // Load the main Timer page
    public function timer()
    {
        return view('focus.timer');
    }

    // Load the Tasks page and pull items directly from your database table
    public function tasks()
    {
        $tasks = Task::latest()->get();
        return view('focus.tasks', compact('tasks'));
    }

    // Handle adding a brand new task from your input form
    public function storeTask(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        Task::create([
            'title' => $request->title,
            'is_completed' => false,
        ]);

        return redirect()->back();
    }

    

    // Toggle a task's completion status (Checked vs Unchecked)
    public function toggleTask($id)
    {
        $task = Task::findOrFail($id);
        $task->is_completed = !$task->is_completed; // Swaps true to false, or false to true
        $task->save();

        return redirect()->back();
    }

    // Delete a task permanently from the database
    public function deleteTask($id)
    {
        $task = Task::findOrFail($id);
        $task->delete();

        return redirect()->back();
    }

    // Load the Stats page with LIVE aggregations from your database
    public function stats()
    {
        // Count how many total tasks you have created
        $totalTasks = Task::count();
        
        // Count how many tasks have 'is_completed' set to true
        $completedTasks = Task::where('is_completed', true)->count();
        
        // Count how many tasks are still pending
        $pendingTasks = Task::where('is_completed', false)->count();

        return view('focus.stats', compact('totalTasks', 'completedTasks', 'pendingTasks'));
    }

        public function logDistraction()
    {
        // Grab the currently logged-in student session
        $user = Auth::user();
        
        // Increment the distractions column in your database user table by 1
        $user->increment('distractions_count'); 

        // Send a JSON response back to the JavaScript API
        return response()->json([
            'success' => true,
            'new_count' => $user->distractions_count
        ]);
    }

    public function storeTimerLog(Request $request)
    {
    $request->validate([
        'duration' => 'required|integer',
    ]);

    TimerLog::create([
        'user_id' => auth()->id(),
        'status' => 'completed',
        'duration_minutes' => $request->duration,
    ]);

    return response()->json(['success' => true, 'message' => 'Session logged successfully!']);
    }
}