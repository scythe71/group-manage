<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $user_id
 * @property int $group_id
 * @property int $task_id
 * @property string $action
 * @property array $metadata
 */
class ActivityLog extends Model
{
    protected $fillable = [
        'user_id',
        'group_id',
        'task_id',
        'action'
    ];

    /**
     * Summary of user associated with the activity log
     * Relasi many-to-one antara ActivityLog dan User
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<User>
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Summary of group associated with the activity log
     * Relasi many-to-one antara ActivityLog dan Group
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<Group>
     */
    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    /**
     * Summary of task associated with the activity log
     * Relasi many-to-one antara ActivityLog dan Task
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<Task>
     */
    public function task()
    {
        return $this->belongsTo(Task::class);
    }
}
