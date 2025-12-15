<?php

namespace App\Http\Controllers;

use App\Models\TaskComment;
use Illuminate\Http\Request;
use App\Services\TaskCommentService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class TaskCommentController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, TaskCommentService $service)
    {
        $validated = $request->validate([
            'task_id' => 'required|exists:tasks,id',
            'comment' => 'required|string|max:1000',
        ]);

        $task = \App\Models\Task::findOrFail($validated['task_id']);

        $this->authorize('create', [TaskComment::class, $task]);
        
        $service->create(auth()->user(), $validated);

        

        return redirect()->back()->with('success', 'Comment added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(TaskComment $comment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TaskComment $comment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TaskComment $comment, TaskCommentService $service)
    {
        $this->authorize('update', $comment);

        $validated = $request->validate([
            'comment' => 'required|string|max:1000',
        ]);

        $service->update(auth()->user(), $comment, $validated);

        return redirect()->back()->with('success','Task comment updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TaskComment $comment, TaskCommentService $service)
    {
        $this->authorize('delete', $comment);

        $service->delete(auth()->user(), $comment);

        return redirect()->back()->with('success','Task comment deleted successfully.');
    }
}
