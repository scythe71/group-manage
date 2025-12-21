<?php

namespace App\Services;

use App\Models\User;
use App\Models\Task;

class TaskService
{
    protected ActivityLogService $logger;

    public function __construct(ActivityLogService $logger)
    {
        $this->logger = $logger;
    }

    public function createTaskByMember(User $member, array $data)
    {
        $data['created_by'] = $member->id;
        $data["status"] = 'waiting_approval';

        $task = Task::create($data);

        // TODO: kirim notifikasi ke leader untuk approval task

        $this->logger->log(
            'created',
            $member,
            $task->group_id,
            $task->id,
            ['entity_type' => 'task']
        );
        return $task;
    }

    public function createTaskByLeader(User $leader, array $data)
    {
        $data['created_by'] = $leader->id;
        $data["status"] = 'todo';

        $task = Task::create($data);

        $this->logger->log(
            'created',
            $leader,
            $task->group_id,
            $task->id,
            ['entity_type' => 'task']
        );
        return $task;
    }

    public function approveTask(Task $task, User $leader)
    {
        if ($task->status !== 'waiting_approval') {
            throw new \Exception('Task is not pending approval.');
        }

        $task->status = 'todo';
        $task->save();

        $this->logger->log(
            'approved',
            $leader,
            $task->group_id,
            $task->id,
            [
                'entity_type' => 'task',
                'verify_type' => 'create'
            ]
        );
        return $task;
    }

    public function rejectTask(Task $task, User $leader)
    {
        if ($task->status !== 'waiting_approval') {
            throw new \Exception('Task is not pending approval.');
        }

        $task->status = 'rejected';
        $task->save();

        $this->logger->log(
            'rejected',
            $leader,
            $task->group_id,
            $task->id,
            [
                'entity_type' => 'task',
                'verify_type' => 'create'
            ]
        );
        return $task;
    }

    public function assignTask(Task $task, User $assignee, User $leader)
    {
        if ($task->status !== 'todo') {
            throw new \Exception('Task is not in todo status.');
        }

        $task->assigned_to = $assignee->id;
        $task->status = 'in_progress';
        $task->save();

        $this->logger->log(
            'assigned',
            $leader,
            $task->group_id,
            $task->id,
            [
                'entity_type' => 'task',
                'assignee_id' => $assignee->id
            ]
        );
        return $task;
    }

    public function reAssignTask(Task $task, User $newAssignee, User $leader)
    {
        if ($task->status !== 'in_progress') {
            throw new \Exception('Only tasks in progress can be reassigned.');
        }

        $task->assigned_to = $newAssignee->id;
        $task->save();

        $this->logger->log(
            'assigned',
            $leader,
            $task->group_id,
            $task->id,
            [
                'entity_type' => 'task',
                'assignee_id' => $newAssignee->id
            ]
        );
        return $task;
    }

    public function update(Task $task, array $data, User $user)
    {
        $task->update($data);

        $this->logger->log(
            'updated',
            $user,
            $task->group_id,
            $task->id,
            [
                'entity_type' => 'task'
            ]
        );
        return $task;
    }

    public function updateProgress(Task $task, $progress, User $user)
    {
        $task->progress_percent = $progress;

        if ($task->progress_percent == 100 && $task->status == 'in_progress') {
            $task->status = 'done_pending';
        }

        $task->save();

        $this->logger->log(
            'updated',
            $user,
            $task->group_id,
            $task->id,
            [
                'entity_type' => 'task'
            ]
        );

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

        $this->logger->log(
            'verified',
            $leader,
            $task->group_id,
            $task->id,
            [
                'entity_type' => 'task',
                'verify_type' => 'submit'

            ]
        );
        return $task;
    }

    public function rejectTaskDone(Task $task, User $leader)
    {
        if ($task->status !== 'done_pending') {
            throw new \Exception('Task is not pending verification.');
        }

        $task->status = 'in_progress';
        $task->save();

        $this->logger->log(
            'rejected',
            $leader,
            $task->group_id,
            $task->id,
            [
                'entity_type' => 'task',
                'verify_type' => 'submit'
            ]
        );
        return $task;
    }

    public function deleteTask(Task $task, User $user)
    {
        $task->delete();

        $this->logger->log(
            'deleted',
            $user,
            $task->group_id,
            $task->id,
            [
                'entity_type' => 'task'
            ]
        );
        return true;
    }
    
}