<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Analysis extends Model
{
    use HasFactory;

    protected $fillable = [
        'emergency_id',
        'user_id',
        'methodology',
        'immediate_cause',
        'root_cause',
        'impact',
        'recommendation_summary',
        'file',
        'analyzed_at',
        'validated',
    ];

    public function emergency()
    {
        return $this->belongsTo(Emergency::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function contributors()
    {
        return $this->belongsToMany(User::class, 'analysis_contributors')
                    ->withPivot('role', 'contribution_summary')
                    ->withTimestamps();
    }


    public function recommendations()
{
    return $this->hasMany(Recommendation::class);
}



}
