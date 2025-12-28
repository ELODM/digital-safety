<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class TaskProgressHistory extends Model
{
    protected $fillable = [
        'task_id',
        'user_id',
        'emergency_id',
        'status',
        'comment',
        'changed_at',
    ];

    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
