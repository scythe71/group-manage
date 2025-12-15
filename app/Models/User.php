<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $password
 * @property bool $role
 */
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * Summary of groups created by the user
     * Relasi one-to-many antara User dan Group
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<Group, User>
     */
    public function groupsCreated()
    {
        return $this->hasMany(Group::class, 'created_by');
    }

    /**
     * Summary of groups the user belongs to
     * Relasi many-to-many antara User dan Group melalui tabel pivot 'group_user'
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<Group>
     */
    public function groups()
    {
        return $this->belongsToMany(Group::class, 'group_user')
                    ->using(GroupUser::class)
                    ->withPivot('role')
                    ->withTimestamps();
    }

    /**
     * Summary of tasks created by the user
     * Relasi one-to-many antara User dan Task untuk tugas yang dibuat oleh user
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<Task, User>
     */
    public function tasksCreated()
    {
        return $this->hasMany(Task::class, 'created_by');
    }

    /**
     * Summary of tasks assigned to the user
     * Relasi one-to-many antara User dan Task untuk tugas yang ditugaskan kepada user
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<Task, User>
     */
    public function tasksAssigned()
    {
        return $this->hasMany(Task::class, 'assigned_to');
    }

    /**
     * Summary of comments made by the user
     * Relasi one-to-many antara User dan Comment
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<TaskComment, User>
     */
    public function taskComments()
    {
        return $this->hasMany(TaskComment::class);
    }

    /**
     * Summary of files uploaded by the user
     * Relasi one-to-many antara User dan File
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<File, User>
     */
    public function filesUploaded()
    {
        return $this->hasMany(File::class, 'uploaded_by');
    }

    /**
     * Summary of activity logs related to the user
     * Relasi one-to-many antara User dan ActivityLog
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<ActivityLog, User>
     */
    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function isAdmin(): bool
    {
        // Assuming there's an 'is_admin' boolean column in the users table
        return $this->role === 'admin';
    }

    /**
     * Check if the user is a leader of a specific group
     *
     * @param Group|int $group
     * @return bool
     */
    public function isLeaderOf(Group|int $group): bool
    {
        $groupId = $group instanceof Group ? $group->id : $group; 
        $pivot = $this->groups()->where('group_id', $groupId)->first();
        return $pivot && $pivot->getAttribute('pivot')?->getAttribute('role') === 'leader';
    }

    /**
     * Check if the user is a member of a specific group
     *
     * @param Group|int $group
     * @return bool
     */
    public function isMemberOf(Group|int $group): bool
    {
        $groupId = $group instanceof Group ? $group->id : $group; 
        return $this->groups()->where('group_id', $groupId)->exists();
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
