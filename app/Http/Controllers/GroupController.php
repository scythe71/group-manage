<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\GroupUser;

class GroupController extends Controller
{
    // public function setCoLeader($groupId, $userId)
    // {
    //     $user = User::findOrFail($userId);

    //     $user->groups()->updateExistingPivot($groupId, [
    //         'role' => GroupUser::ROLE_MEMBER
    //     ]);

    //     return back()->with('success', 'User has been set as co-leader.');
    // }
}
