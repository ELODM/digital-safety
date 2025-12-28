<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Recommendation extends Model
{
    use HasFactory;

    protected $fillable = [
        'analysis_id',
        'proposed_by',
        'assigned_to',
        'description',
        'priority',
        'status',
        'due_date',
        'file',
    ];

    public function analysis()
    {
        return $this->belongsTo(Analysis::class);
    }

    public function proposer()
    {
        return $this->belongsTo(User::class, 'proposed_by');
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
