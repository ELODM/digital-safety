<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Projet extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
    'start_date',
    'status',
    'description',
    'site_id',
    'responsible_id',
    'document',
    'emergency_id',
    ];


    public function site()
{
    return $this->belongsTo(Site::class ,'site_id');
}
public function person() {
    return $this->belongsTo(User::class, 'person_id');
}
public function responsible()
{
    return $this->belongsTo(User::class, 'responsible_id');
}
// public function emergencies()
// {
//     return $this->hasMany(Emergency::class, 'projet_id');
// }
// public function tasks()
// {
//     return $this->hasMany(Task::class);
// }

public function emergency()
{
    return $this->belongsTo(Emergency::class, 'emergency_id');
}
public function tasks()
{
    return $this->hasMany(Task::class, 'projet_id');
}


}

