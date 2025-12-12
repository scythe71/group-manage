<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * @property int $group_id
 * @property int $user_id
 * @property string $role
 */
class GroupUser extends Pivot
{
    /**
     * Define role constants
     */
    public const ROLE_LEADER = "leader";
    public const ROLE_MEMBER = "member";

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'group_id',
        'user_id',
        'role'
    ];

    /**
     * Summary of users in the group
     * Relasi many-to-one antara GroupUser dan User
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<User, GroupUser>
     */
    public function user() {
        return $this->belongsTo(User::class);
    }

    /**
     * Summary of groups associated with the user
     * Relasi many-to-one antara GroupUser dan Group
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<Group, GroupUser>
     */
    public function group() {
        return $this->belongsTo(Group::class);
    }
}
