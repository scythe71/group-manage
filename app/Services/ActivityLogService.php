<?php

namespace App\Services;

use App\Models\User;
use App\Models\Task;
use App\Models\TaskComment;
use App\Models\Group;
use App\Models\ActivityLog;

class ActivityLogService
{
    public function log(
        string $action,
        User $performedBy,
        ?int $groupId = null,
        ?int $taskId = null,
        ?array $metadata = null
    )
    {
        ActivityLog::create([
            'id' => $performedBy->id,
            'group_id' => $groupId,
            'task_id' => $taskId,
            'action' => $action,
            'metadata' => $metadata
        ]);
    }
}