<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $group_id
 * @property int $created_by
 * @property int $assigned_to
 * @property string $title
 * @property string $description
 * @property string $deadline
 * @property string $status
 * @property int $progress_percent
 */
class Task extends Model
{
    // public const STATUS_WAITING_APPROVAL = 'waiting_approval';
    // public const STATUS_TODO = 'todo';
    // public const STATUS_IN_PROGRESS = 'in_progress';
    // public const STATUS_DONE_PENDING = 'done_pending';
    // public const STATUS_DONE_VERIFIED = 'done_verified';
    // public const STATUS_REJECTED = 'rejected';
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'group_id',
        'created_by',
        'assigned_to',
        'title',
        'description',
        'deadline',
        'status',
        'progress_percent',
    ];

    /**
     * Summary of the group to which the task belongs
     * Relasi many-to-one antara Task dan Group
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<Group>
     */
    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    /**
     * Summary of the user who created the task
     * Relasi many-to-one antara Task dan User untuk tugas yang dibuat oleh user
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<User>
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Summary of the user to whom the task is assigned
     * Relasi many-to-one antara Task dan User untuk tugas yang ditugaskan kepada user
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<User>
     */
    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * Summary of comments made on the task
     * Relasi one-to-many antara Task dan Comment
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<TaskComment, Task>
     */
    public function comments()
    {
        return $this->hasMany(TaskComment::class);
    }

    /**
     * Summary of files attached to the task
     * Relasi one-to-many antara Task dan File
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<File, Task>
     */
    public function files()
    {
        return $this->hasMany(File::class);
    }

    /**
     * Summary of activity logs related to the task
     * Relasi one-to-many antara Task dan ActivityLog
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<ActivityLog, Task>
     */
    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }
}
