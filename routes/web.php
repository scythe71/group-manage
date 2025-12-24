<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\TaskCommentController;

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Group
    Route::resource('groups', GroupController::class);
    Route::patch('/groups/{group}/changeLeader', [GroupController::class, 'changeLeader'])->name('groups.changeLeader');
    Route::post('/groups/{group}/addMember', [GroupController::class, 'addMember'])->name('groups.addMember');

    //Task
    Route::resource('groups.tasks', TaskController::class);
    Route::patch('/groups/{group}/tasks/{task}/approve', [TaskController::class, 'approve'])
           ->name('groups.tasks.approve');
    Route::patch('/groups/{group}/tasks/{task}/reject', [TaskController::class, 'reject'])
           ->name('groups.tasks.reject');
    Route::patch('/groups/{group}/tasks/{task}/assign', [TaskController::class, 'assign'])
           ->name('groups.tasks.assign');
    Route::patch('/groups/{group}/tasks/{task}/updateProgress', [TaskController::class, 'updateProgress'])
           ->name('groups.tasks.updateProgress');
    Route::patch('/groups/{group}/tasks/{task}/verifyDone', [TaskController::class, 'verifyDone'])
           ->name('groups.tasks.verifyDone');
    Route::patch('/groups/{group}/tasks/{task}/rejectDone', [TaskController::class, 'rejectDone'])
           ->name('groups.tasks.rejectDone');
    
    //file
    Route::get('/groups/{group}/tasks/{task}/files/{file}', [FileController::class, 'download'])->name('groups.tasks.files.download');
    Route::post('/groups/{group}/tasks/{task}/files', [FileController::class, 'store'])->name('groups.tasks.files.store');
    Route::delete('/groups/{group}/tasks/{task}/files/{file}', [FileController::class, 'destroy'])->name('groups.tasks.files.destroy');

    //Comment
    Route::post('/groups/{group}/tasks/{task}/comments', [TaskCommentController::class, 'store'])->name('groups.tasks.comments.store');
    Route::delete('/groups/{group}/tasks/{task}/comments/{comment}', [TaskCommentController::class, 'destroy'])->name('groups.tasks.comments.destroy');
    Route::patch('/groups/{group}/tasks/{task}/comments/{comment}', [TaskCommentController::class, 'update'])->name('groups.tasks.comments.update');
});

require __DIR__.'/auth.php';