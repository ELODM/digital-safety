<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;
    protected $fillable = [
        'title', 'description', 'site_id', 'start_date', 'due_date',
        'projet_id', 'user_id', 'status', 'observations', 'attachment',
    ];

    public function site()
{
       return $this->belongsTo(Site::class, 'site_id');
}

public function project()
{
    return $this->belongsTo(Projet::class, 'projet_id');
}


public function user()
{
    return $this->belongsTo(User::class, 'user_id');
}






public function assignedUsers()
{
    return $this->belongsToMany(User::class, 'user_list_tasks')
                ->withPivot('progress')
                ->withTimestamps();
}

public function histories()
{
    return $this->hasMany(TaskProgressHistory::class, 'task_id');
}


}
