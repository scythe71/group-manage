<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $task_id
 * @property int $user_id
 * @property string $comment
 */
class TaskComment extends Model
{
    protected $fillable = [
        'task_id',
        'user_id',
        'comment'
    ];

    /**
     * Summary of the user who made the comment
     * Relasi many-to-one antara Comment dan User
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<User>
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Summary of the task on which the comment was made
     * Relasi many-to-one antara Comment dan Task
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<Task>
     */
    public function task() {
        return $this->belongsTo(Task::class);
    }
}
