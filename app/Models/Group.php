<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 * @property string $description
 * @property int $user_id
 */
class Group extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'description',
        'user_id'
    ];

    /**
     * Summary of creator who created the group
     * Relasi many-to-one antara Group dan User
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<User, Group>
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Summary of members(users) belonging to the group
     * Relasi many-to-many antara Group dan User melalui tabel pivot 'group_user'
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<User>
     */
    public function members()
    {
        return $this->belongsToMany(User::class, 'group_user')
                    ->using(GroupUser::class)
                    ->withPivot('role')
                    ->withTimestamps();
    }

    /**
     * Summary of the leader of the group
     * Mendapatkan anggota dengan peran 'leader' dari relasi members
     * @return User|null
     */
    public function leader()
    {
        return $this->members()->wherePivot('role', 'leader')->first();
    }

    /**
     * Summary of tasks in the group
     * Relasi one-to-many antara Group dan Task
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<Task, Group>
     */
    public function tasks() {
        return $this->hasMany(Task::class);
    }

    /**
     * Summary of activity logs related to the group
     * Relasi one-to-many antara Group dan ActivityLog
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<ActivityLog, Group>
     */
    public function activityLogs() {
        return $this->hasMany(ActivityLog::class);
    }
}
