<?php

namespace App\Http\Controllers;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Models\File;
use App\Models\Task;
use App\Http\Requests\FileRequest;
use App\Services\FileService;
use Illuminate\Support\Facades\Storage;

use Illuminate\Http\Request;

class FileController extends Controller
{
    use AuthorizesRequests;

    public function store(Request $request, Task $task, FileService $service)
    {
        $this->authorize("create", [File::class, $task]);

        $validated = $request->validate([
            'task_id' => 'required|exists:tasks,id',
            'file' => 'required|file|max:10240', // max 10MB
        ]);

        $service->upload($request->user(), $task, $validated['file']);

        return redirect()->back()->with('success', 'File uploaded successfully.');
    }

    public function destroy(File $file, FileService $service)
    {
        $this->authorize("delete", $file);

        $service->delete(auth()->user(), $file );

        return redirect()->back()->with('success', 'File deleted successfully.');
    }
    
    public function download(File $file)
    {
        $this->authorize("view", $file);

        return Storage::download($file->file_path, $file->original_name);
    }
    
}
