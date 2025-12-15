<?php

namespace App\Services;

use App\Models\User;
use App\Models\Task;

class TaskService
{

    public function createTaskByMember(User $member, array $data)
    {
        $data['created_by'] = $member->id;
        $data["status"] = 'waiting_approval';

        $task = Task::create($data);

        // TODO: kirim notifikasi ke leader untuk approval task

        //ActivityLogService::log('created', $task, $member);
        return $task;
    }

    public function createTaskByLeader(User $leader, array $data)
    {
        $data['created_by'] = $leader->id;
        $data["status"] = 'todo';

        $task = Task::create($data);

        //ActivityLogService::log('created', $task, $leader);
        return $task;
    }

    public function approveTask(Task $task, User $leader)
    {
        if ($task->status !== 'waiting_approval') {
            throw new \Exception('Task is not pending approval.');
        }

        $task->status = 'todo';
        $task->save();

        //ActivityLogService::log('approved', $task, $leader);
        return $task;
    }

    public function rejectTask(Task $task, User $leader)
    {
        if ($task->status !== 'waiting_approval') {
            throw new \Exception('Task is not pending approval.');
        }

        $task->status = 'rejected';
        $task->save();

        //ActivityLogService::log('rejected', $task, $leader);
        return $task;
    }

    public function assignTask(Task $task, User $member)
    {
        if ($task->status !== 'todo') {
            throw new \Exception('Task is not in todo status.');
        }

        $task->assigned_to = $member->id;
        $task->status = 'in_progress';
        $task->save();

        //ActivityLogService::log('in_progress', $task, $member);
        return $task;
    }

    public function reAssignTask(Task $task, User $newAssignee)
    {
        if ($task->status !== 'in_progress') {
            throw new \Exception('Only tasks in progress can be reassigned.');
        }

        $task->assigned_to = $newAssignee->id;
        $task->save();

        //ActivityLogService::log('reassigned', $task, $newAssignee);
        return $task;
    }

    public function update(Task $task, array $data, User $user)
    {
        $task->update($data);

        //ActivityLogService::log('updated', $task, $user);
        return $task;
    }

    public function updateProgress(Task $task, $progress)
    {
        $task->progress_percent = $progress;

        if ($task->progress_percent == 100 && $task->status == 'in_progress') {
            $task->status = 'done_pending';
        }

        $task->save();

        //$assignee = $task->assignee;
        //ActivityLogService::log('progress_updated', $task, $assignee);

        return $task;
    }

    public function verifyTask(Task $task, User $leader)
    {
        if ($task->status !== 'done_pending') {
            throw new \Exception('Task is not pending verification.');
        }

        $task->status = 'done_verified';
        $task->save();

        // TODO: kirim notifikasi ke leader untuk approval done_pending

        //ActivityLogService::log('verified', $task, $leader);
        return $task;
    }

    public function rejectTaskDone(Task $task, User $leader)
    {
        if ($task->status !== 'done_pending') {
            throw new \Exception('Task is not pending verification.');
        }

        $task->status = 'in_progress';
        $task->save();

        //ActivityLogService::log('rejected', $task, $leader);
        return $task;
    }

    public function deleteTask(Task $task, User $user)
    {
        $task->delete();

        //ActivityLogService::log('deleted', $task, $user);
        return true;
    }
    
}