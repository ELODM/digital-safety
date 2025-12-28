<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Emergency extends Model
{
    use HasFactory;
    protected $fillable = [
        'type', 'site', 'location', 'date_time',
        'reported_by', 'severity', 'description',
        'attachment', 'preliminary_actions'
    ];

    public function projet()
{
    return $this->hasOne(Projet::class, 'emergency_id');
}

public function projetAssocie()
{
    return $this->belongsTo(Projet::class, 'projet_id');
}




public function tasks()
{
    return $this->hasManyThrough(Task::class, Projet::class, 'emergency_id', 'projet_id');
}



public function getProgressAttribute()
{
    $total = $this->tasks()->count();
    if ($total === 0) return 0;

    $completed = $this->tasks()->where('tasks.status', 'Completed')->count(); // ✅ colonne désambiguïsée
    return round(($completed / $total) * 100);
}




public function getIsResolvedAttribute()
{
    return $this->progress === 100;
}




public function getComputedProgressAttribute()
{
    $tasks = $this->projet?->tasks ?? collect();
    $total = $tasks->count();
    if ($total === 0) return 0;

    $completed = $tasks->where('status', 'Completed')->count();
    return round(($completed / $total) * 100);
}




public function interventions()
{
    return $this->hasMany(Intervention::class);
}


}
