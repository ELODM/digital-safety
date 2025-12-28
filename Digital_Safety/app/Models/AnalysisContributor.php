<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnalysisContributor extends Model
{
    use HasFactory;

    protected $fillable = [
        'analysis_id',
        'user_id',
        'role',
        'contribution_summary',
    ];

    public function analysis()
    {
        return $this->belongsTo(Analysis::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
