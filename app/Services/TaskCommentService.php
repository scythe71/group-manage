<?php

namespace App\Services;

use App\Models\User;
use App\Models\TaskComment;

class TaskCommentService
{
    public function create(User $user, array $data)
    {
        $data["user_id"] = $user->id;

        $comment = TaskComment::create($data);

        // ActivityLogService::log('commented', $comment, $user);

        return $comment;
    }

    public function update(User $user, TaskComment $comment, array $data)
    {
        $comment->update($data);

        // ActivityLogService::log('updated_comment', $comment, $user);

        return $comment;
    }

    public function delete(User $user, TaskComment $comment)
    {
        $comment->delete();

        // ActivityLogService::log('deleted_comment', $comment, $user);
    }
}