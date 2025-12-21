<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;
use App\Models\Group;
use Illuminate\Auth\Access\HandlesAuthorization;

class TaskPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user, Group $group): bool
    {
        return $user->isMemberOf($group);
    }

    /**
     * Determine whether the user can view the task.
     */
    public function view(User $user, Task $task): bool
    {
        return $user->isMemberOf($task->group_id);
    }

    /**
     * Summary of create
     * User create lanjut ke status waiting approval, ketua lanjut ke status todo
     */
    public function create(User $user, Task $task): bool
    {
        return $user->isMemberOf($task->group_id);
    }

    /**
     * Summary of assign
     * Hanya ketua yang bisa assign tugas
     */
    public function assign(User $user, Task $task): bool
    {
        return $user->isLeaderOf($task->group_id);
    }

    public function reAssign(User $user, Task $task): bool
    {
        return $user->isLeaderOf($task->group_id)
            && $task->status === 'in_progress';
    }

    /**
     * Summary of task title/description update
     * Hanya ketua atau yang membuat tugas yang bisa update
     */
    public function update(User $user, Task $task): bool
    {
        return $task->created_by === $user->id || $user->isLeaderOf($task->group_id);
    }

    /**
     * Summary of task progress update
     * Hanya yang melaksanakan tugas yang bisa update progress
     */
    public function updateProgress(User $user, Task $task): bool
    {
        return $task->assigned_to === $user->id;
    }

    // /**
    //  * Summary of submitDone waiting approval
    //  * Hanya yang melaksanakan tugas yang bisa
    //  */
    // public function submitDone(User $user, Task $task): bool
    // {
    //     return $task->assigned_to === $user->id;
    // }

    /**
     * Summary of verify task done
     * Hanya ketua yang bisa verifikasi tugas selesai
     */
    public function approve(User $user, Task $task): bool
    {
        return $user->isLeaderOf($task->group_id);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Task $task): bool
    {
        return $task->created_by === $user->id || $user->isLeaderOf( $task->group_id);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Task $task): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Task $task): bool
    {
        return false;
    }
}
