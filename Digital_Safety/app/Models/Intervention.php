<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Intervention extends Model
{
    use HasFactory;

    protected $fillable = [
        'emergency_id',
        'project_id',
        'task_id',
        'user_id',
        'started_at',
        'ended_at',
        'description',
        'observations',
        'file',
    ];

    public function emergency()
    {
        return $this->belongsTo(Emergency::class);
    }

    public function project()
    {
        return $this->belongsTo(Projet::class);
    }

    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
