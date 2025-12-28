<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];


    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

public function assignedTasks()
{
    return $this->belongsToMany(Task::class, 'user_list_tasks', 'user_id', 'task_id')
                ->withPivot('progress')
                ->withTimestamps();
}


public function analysisContributions()
{
    return $this->belongsToMany(Analysis::class, 'analysis_contributors')
        ->withPivot('role', 'contribution_summary')
        ->withTimestamps();
}

public function proposedRecommendations()
{
    return $this->hasMany(Recommendation::class, 'proposed_by');
}

public function assignedRecommendations()
{
    return $this->hasMany(Recommendation::class, 'assigned_to');
}




}
