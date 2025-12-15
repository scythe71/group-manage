<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $task_id
 * @property string $file_path
 * @property int $uploaded_by
 * @property string $original_name
 * @property string $mime_type
 * @property int $size
 */
class File extends Model
{
    protected $fillable = [
        'task_id',
        'file_path',
        'uploaded_by',
        'original_name',
        'mime_type',
        'size',

    ];

    /**
     * Summary of the task to which the file belongs
     * Relasi many-to-one antara File dan Task
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<Task>
     */
    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    /**
     * Summary of the user who uploaded the file
     * Relasi many-to-one antara File dan User
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<User>
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
