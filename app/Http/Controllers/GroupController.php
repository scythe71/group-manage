<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Group;
use App\Services\GroupService;
use App\Http\Requests\GroupStoreRequest;
use App\Http\Requests\GroupUpdateRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class GroupController extends Controller
{
    use AuthorizesRequests;
    
    public function index()
    {
        $groups = auth()->user()->groups()->latest()->paginate(10);
        return view('group.index' , compact('groups'));
    }

    public function show(Group $group)
    {
        $this->authorize("view", $group);

        return view("groups.show", compact("group"));
        
    }

    public function create()
    {
        return view("groups.create");
    }

    public function store(GroupStoreRequest $request, GroupService $service)
    {
        
        $validated = $request->validated();

        $service->create($request->user(), $validated);

        return redirect()->back()->with("success", "Group created successfully.");
    }

    public function changeLeader(Request $request, Group $group, GroupService $service)
    {
        $this->authorize("changeLeader", $group);

        $validated = $request->validate([
            "new_leader_id" => "required|exists:users,id",
        ]);

        $newLeaderId = $validated["new_leader_id"];
        $newLeader = User::findOrFail($newLeaderId);

        // Implement the logic to change the group leader here.
        // This might involve updating roles in the pivot table.
        $service->changeLeader($request->user(), $group, $newLeader);

        return redirect()->back()->with("success", "Group leader changed successfully.");
    }

    public function edit(Group $group)
    {
        $this->authorize("update", $group);

        return view("groups.edit", compact("group"));
    }

    public function update(GroupUpdateRequest $request, Group $group, GroupService $service)
    {
        $this->authorize("update", $group);

        $validated = $request->validated();

        $service->update($request->user(), $group, $validated);

        return redirect()->back()->with("success", "Group updated successfully.");
    }

    public function addMember(Request $request, Group $group, GroupService $service)
    {
        $this->authorize("addMember", $group);

        $validated = $request->validate([
            "user_id" => "required|exists:users,id",
        ]);
        
        $user = User::findOrFail($validated["user_id"]);

        try {
            $service->addMember(auth()->user(), $group, $user);

            return redirect()->back()->with("success", "Member added successfully.");
        }
        catch (\Exception $e) {
            return redirect()->back()->with("error", $e->getMessage());
        }
    }

    // public function removeMember(Request $request, Group $group, GroupService $service)
    // {
    //     $this->authorize("removeMember", $group);

    //     $validated = $request->validate([
    //         "user_id" => "required|exists:users,id",
    //     ]);

    //     $userId = $validated["user_id"];
    //     $user = User::findOrFail($userId);
    //     $service->removeMember( auth()->user(), $group, $user);

    //     return redirect()->back()->with("success", "Member removed successfully.");
    // }

    public function destroy(Group $group, GroupService $service)
    {
        $this->authorize("delete", $group);

        $service->delete( auth()->user(), $group);

        return redirect()->back()->with("success", "Group deleted successfully.");
    }
}
