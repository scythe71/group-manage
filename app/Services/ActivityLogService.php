<?php

namespace App\Services;

use App\Models\User;
use App\Models\Task;
use App\Models\TaskComment;
use App\Models\Group;
use App\Models\ActivityLog;

class ActivityLogService
{
    // public function log(string $action, $entity, User $performedBy)
    // {
    //     ActivityLog::create([
    //         'user_id' => $performedBy->id,
    //         'task_id' => ($entity instanceof Task) ? $entity->id : 
    //                      ((!$entity instanceof Task) ? $entity->task_id : 
    //                      null),
    //         'group_id' => ($entity instanceof Group) ? $entity->id : 
    //                       (($entity instanceof Task) ? $entity->group_id : 
    //                       ((!$entity instanceof Task) ? $entity->task->group_id : 
    //                       null)),
    //         'action' => $action,
    //         'timestamp' => now(),
    //     ]);
    // }
}