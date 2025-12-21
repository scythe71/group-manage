<?php

namespace App\Services;

use App\Models\User;
use App\Models\TaskComment;
use App\Models\Task;

class TaskCommentService
{
    protected ActivityLogService $logger;

    public function __construct(ActivityLogService $logger)
    {
        $this->logger = $logger;
    }

    public function create(User $user, array $data, Task $task)
    {
        $data["user_id"] = $user->id;

        $comment = TaskComment::create($data);

        $this->logger->log(
            'created',
            $user,
            $task->group_id,
            $task->id,
            [
                'entity_type' => 'comment'
            ]
        );

        return $comment;
    }

    public function update(User $user, TaskComment $comment, array $data)
    {
        $comment->update($data);

        $this->logger->log(
            'updated',
            $user,
            $comment->task->group_id,
            $comment->task_id,
            [
                'entity_type' => 'comment'
            ]
        );

        return $comment;
    }

    public function delete(User $user, TaskComment $comment)
    {
        $comment->delete();

        $this->logger->log(
            'deleted',
            $user,
            $comment->task->group_id,
            $comment->task_id,
            [
                'entity_type' => 'comment'
            ]
        );
    }
}