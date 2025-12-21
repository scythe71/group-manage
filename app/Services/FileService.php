<?php

namespace App\Services;
use App\Models\User;
use App\Models\File;
use App\Models\Task;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class FileService
{
    protected ActivityLogService $logger;

    public function __construct(ActivityLogService $logger)
    {
        $this->logger = $logger;
    }

    public function upload(User $user, Task $task, UploadedFile $file): File
    {
        $path = $file->store("tasks/{$task->id}");

        $file = File::create([
            'task_id' => $task->id,
            'uploaded_by' => $user->id,
            'file_path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
        ]);

        $this->logger->log(
            'created', 
            $user, 
            $task->group_id, 
            $task->id,
            [
                'entity_type' => 'file'
            ]
        );

        return $file;
    }

    public function delete(User $user, File $file): void
    {
        Storage::delete($file->file_path);
        $file->delete();

        $this->logger->log(
            'deleted', 
            $user, 
            $file->task->group_id, 
            $file->task_id, 
            ['entity_type' => 'file']
        );
        
    }
}