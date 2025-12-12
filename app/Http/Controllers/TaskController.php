<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests; // Add this line to use AuthorizesRequests trait

class TaskController extends Controller
{
    /**
     * use AuthorizesRequests trait to enable authorization methods
     */
    use AuthorizesRequests;

    /**
     * Display the specified task.
     */
    public function show(Task $task)
    {
        // Authorize the viewing of the task
        $this->authorize('view', $task); // Will call TaskPolicy@view

        return view('tasks.show', compact('task'));
    }

    /**
     * Show the form for creating a new task.
     */
    public function create()
    {
        return view('tasks.create');
    }

    /**
     * Store a newly created task in storage.
     */
    public function store(Request $request, TaskService $service)
    {
        $validated = $request->validate([
            'group_id' => 'required|exists:groups,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'deadline'=> 'required|date'
        ]);

        // Create a temporary Task instance to check authorization
        $task = new Task([
            'group_id' => $validated['group_id']
        ]);

        // Authorize the creation of the task
        $this->authorize('create', $task);

        // Check if the user is a leader or member to create task accordingly
        $user = auth()->user();

        if ($user->isLeaderOf($validated['group_id'])) {
            // By pass the waiting approval for leaders
            $task = $service->createTaskByLeader($user, $validated);
            return back()->with('success','Task created by leader');
        }

        // For members, create task with waiting approval status
        $task = $service->createTaskByMember($user, $validated);
        return back()->with('success','Task created by member, waiting for approval');
    }

    /**
     * Assign a task to a team member.
     */
    public function assign(Request $request, Task $task, TaskService $service)
    {
        // Authorize the assignment of the task
        $this->authorize('assign', $task); // Will call TaskPolicy@assign

        // Validate the request
        $memberId = $request->input('assigned_to');
        $member = User::findOrFail($memberId);

        // Assign the task using the service
        $service->assignTask($task, $member);

        return redirect()->back()->with('success','Task Assigned');
    }

    /**
     * Show the form for editing the specified task.
     */
    public function edit(Task $task)
    {
        // Authorize the editing of the task
        $this->authorize('update', $task); // Will call TaskPolicy@update

        return view('tasks.edit', compact('task'));
    }

     /**
     * Update the specified task in storage.
     */

    public function update(Request $request, Task $task, TaskService $service)
    {
        // Authorize the update of the task
        $this->authorize('update', $task); // Will call TaskPolicy@update

        // Validate the request
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|nullable|string',
            'deadline'=> 'sometimes|required|date'
        ]);

        // Update the task using the service
        $service->update($task, $validated);

        return redirect()->back()->with('success','Task Updated');
    }

    public function updateProgress(Request $request, Task $task, TaskService $service)
    {
        // Authorize the update of the task
        $this->authorize('updateProgress', $task); // Will call TaskPolicy@updateProgress

        // Update the task progress using the service
        $service->updateProgress($task, $request->progress);

        return response()->json(['success' => true]);
    }

    public function verify(Task $task, TaskService $service)
    {
        // Authorize the verification of the task
        $this->authorize('verify', $task); // Will call TaskPolicy@verify

        // Verify the task using the service
        $service->verifyTask($task, auth()->user());

        return redirect()->back()->with('success','Task Verified');
    }
}
