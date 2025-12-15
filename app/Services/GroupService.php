<?php

namespace App\Services;

use App\Models\User;
use App\Models\GroupUser;
use App\Models\Group;

class GroupService
{
    public function create(User $user, array $data)
    {
        $data["created_by"] = $user->id;

        $group = Group::create($data);

        $group->members()->attach($user->id, ['role' => 'leader']);

        // ActivityLogService::log('created', $group, $user);

        return $group;
    }

    public function update(User $leader, Group $group, array $data)
    {
        $group->update($data);

        // ActivityLogService::log('updated', $group, $leader);

        return $group;
    }

    public function changeLeader(User $currentLeader, Group $group, User $newLeader)
    {
        // Update current leader to member
        $group->members()->updateExistingPivot($currentLeader->id, ['role' => 'member']);

        // Update new leader
        $group->members()->updateExistingPivot($newLeader->id, ['role' => 'leader']);

        // ActivityLogService::log('changed_leader', $group, $currentLeader, $newLeader);

        return true;
    }

    public function addMember(User $leader, Group $group, User $newMember)
    {
        if ($group->members()->where('users.id', $newMember->id)->exists()) {
            // Member already in group
            throw new \Exception("User is already a member of the group.");
        }

        $group->members()->attach($newMember->id, ['role' => 'member']);

        // ActivityLogService::log('added_member', $group, $leader, $newMember);
        return true;
    }

    // public function removeMember(User $leader, Group $group, User $exMember)
    // {
    //     $group->members()->detach($exMember->id);

    //     // ActivityLogService::log('removed_member', $group, $leader, $exMember);
    //     return true;
    // }

    public function delete(User $leader, Group $group)
    {
        $group->delete();

        // ActivityLogService::log('deleted', $group, $leader);
        return true;
    }
}