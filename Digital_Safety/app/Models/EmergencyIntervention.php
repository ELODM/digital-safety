<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmergencyIntervention extends Model
{
    use HasFactory;

    protected $fillable = [
        'emergency_id',
        'team',
        'action',
        'start_time',
        'end_time',
        'observations',
    ];

    public function emergency()
    {
        return $this->belongsTo(Emergency::class);
    }
}
