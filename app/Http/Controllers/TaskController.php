<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Task;
use App\Models\Group;
use App\Services\TaskService;
use App\Http\Requests\TaskStoreRequest;
use App\Http\Requests\TaskUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests; // Add this line to use AuthorizesRequests trait

class TaskController extends Controller
{
    use AuthorizesRequests;

    public function index(Group $group)
    {
        $this->authorize('viewAny', $group);
        $tasks = $group->tasks()->latest()->paginate(10);
        return view('tasks.index', compact('tasks'));
    }
    
    /**
     * Display the specified task.
     */
    public function show(Group $group,Task $task)
    {
        // Authorize the viewing of the task
        abort_if($task->group_id !== $group->id, 403);
        $this->authorize('view', $task); // Will call TaskPolicy@view

        $comments = $task->comments()->latest()->paginate(10);

        return view('tasks.show', compact('task', 'comments'));
    }

    /**
     * Show the form for creating a new task.
     */
    public function create(Task $task)
    {
        // Authorize the creation of the task
        $this->authorize('create', $task); // Will call TaskPolicy@create

        return view('tasks.create');
    }

    /**
     * Store a newly created task in storage.
     */
    public function store(TaskStoreRequest $request, TaskService $service)
    {
        $validated = $request->validated();

        // Create a temporary Task instance to check authorization
        $task = new Task([
            'group_id' => $validated['group_id']
        ]);

        // Authorize the creation of the task
        $this->authorize('create', $task);

        // Check if the user is a leader or member to create task accordingly
        $user = $request->user();

        if ($user->isLeaderOf($validated['group_id'])) {
            // By pass the waiting approval for leaders
            $service->createTaskByLeader($user, $validated);
            return back()->with('success','Task created by leader');
        }

        // For members, create task with waiting approval status
        $service->createTaskByMember($user, $validated);
        return back()->with('success','Task created by member, waiting for approval');
    }

    public function approve(Task $task, TaskService $service)
    {
        // Authorize the approval of the task
        $this->authorize('approve', $task); // Will call TaskPolicy@approve

        try {
            // Approve the task using the service
            $service->approveTask($task, auth()->user());

            return redirect()->back()->with('success','Task Approved');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function reject(Task $task, TaskService $service)
    {
        // Authorize the rejection of the task
        $this->authorize('approve', $task); // Will call TaskPolicy@approve

        try {
            // Reject the task using the service
            $service->rejectTask($task, auth()->user());

            return redirect()->back()->with('success','Task Rejected');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Assign a task to a team member.
     */
    public function assign(Request $request, Task $task, TaskService $service)
    {
        // Authorize the assignment of the task
        $this->authorize('assign', $task); // Will call TaskPolicy@assign

        // Validate the request
        $validated = $request->validate([
            'assigned_to' => 'required|exists:users,id'
        ]);
        $memberId = $validated['assigned_to'];
        $member = User::findOrFail($memberId);
        
        try {
            if ($task->assigned_to !== null) {
                $service->reAssignTask($task, $member, $request->user());

                return redirect()->back()->with('success','Task Re-Assigned');
            }
            // Assign the task using the service
            $service->assignTask($task, $member, $request->user());

            return redirect()->back()->with('success','Task Assigned');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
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

    public function update(TaskUpdateRequest $request, Task $task, TaskService $service)
    {
        // Authorize the update of the task
        $this->authorize('update', $task); // Will call TaskPolicy@update

        // Validate the request
        $validated = $request->validated();

        // Update the task using the service
        $service->update($task, $validated, auth()->user());

        return redirect()->back()->with('success','Task Updated');
    }

    /**
     * Update the progress of the specified task.
     */
    public function updateProgress(Request $request, Task $task, TaskService $service)
    {
        // Authorize the update of the task
        $this->authorize('updateProgress', $task); // Will call TaskPolicy@updateProgress

        // Update the task progress using the service
        $service->updateProgress($task, $request->progress, auth()->user());

        return response()->json(['success' => true]);
    }

    /**
     * Verify the specified task.
     */
    public function verifyDone(Task $task, TaskService $service)
    {
        // Authorize the verification of the task
        $this->authorize('approve', $task); // Will call TaskPolicy@verify

        try {
            // Verify the task using the service
            $service->verifyTask($task, auth()->user());

            return redirect()->back()->with('success','Task Verified');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function rejectDone(Task $task, TaskService $service)
    {
        // Authorize the rejection of the task
        $this->authorize('approve', $task); // Will call TaskPolicy@approve

        try {
            // Reject the task using the service
            $service->rejectTaskDone($task, auth()->user());

            return redirect()->back()->with('success','Task Rejected');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified task from storage.
     */
    public function destroy(Task $task, TaskService $service)
    {
        // Authorize the deletion of the task
        $this->authorize('delete', $task); // Will call TaskPolicy@delete

        $service->deleteTask($task, auth()->user());

        return redirect()->back()->with('success','Task Deleted');
    }
}
