<?php

namespace App\Services;

use App\Models\User;
use App\Models\GroupUser;
use App\Models\Group;

class GroupService
{
    protected ActivityLogService $logger;

    public function __construct(ActivityLogService $logger)
    {
        $this->logger = $logger;
    }

    public function create(User $user, array $data)
    {
        $data["created_by"] = $user->id;

        $group = Group::create($data);

        $group->members()->attach($user->id, ['role' => 'leader']);

        $this->logger->log(
            'create group', 
            $user,
            $group->id,
            null,
            [
                'entity_type' => 'group'
            ]
        );

        return $group;
    }

    public function update(User $leader, Group $group, array $data)
    {
        $group->update($data);

        $this->logger->log(
            'updated', 
            $leader, 
            $group->id,
            null,
            [
                'entity_type' => 'group'
            ]
        );

        return $group;
    }

    public function changeLeader(User $currentLeader, Group $group, User $newLeader)
    {
        // Update current leader to member
        $group->members()->updateExistingPivot($currentLeader->id, ['role' => 'member']);

        // Update new leader
        $group->members()->updateExistingPivot($newLeader->id, ['role' => 'leader']);

        $this->logger->log(
            action: 'changed_leader', 
            performedBy: $currentLeader, 
            groupId: $group->id,
            metadata:['new_leader_id' => $newLeader->id]
        );

        return true;
    }

    public function addMember(User $leader, Group $group, User $newMember)
    {
        if ($group->members()->where('users.id', $newMember->id)->exists()) {
            // Member already in group
            throw new \Exception("User is already a member of the group.");
        }

        $group->members()->attach($newMember->id, ['role' => 'member']);

        $this->logger->log(
            'adding a member',
            $leader,
            $group->id,
            null,
            ['new_member_id' => $newMember->id]
        );

        return true;
    }

    // public function removeMember(User $leader, Group $group, User $exMember)
    // {
    //     $group->members()->detach($exMember->id);

    //     $this->logger->log(
        //     'remove a member',
        //     $leader,
        //     $group->id,
        //     null,
        //     ['old_member_id' => $exMember->id]
        // );
        
    //     return true;
    // }

    public function delete(User $leader, Group $group)
    {
        $group->delete();

        $this->logger->log(
            'deleted',
            $leader,
            $group->id,
            metadata: [
                'entity_type' => 'group'
            ]
        );
        
        return true;
    }
}