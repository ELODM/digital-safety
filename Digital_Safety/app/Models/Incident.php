<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Incident extends Model
// {
//     use HasFactory;
//     protected $fillable = [
//         'lib',
//         'description',
//         'projet_id',
//     ];
// }

{
    protected $fillable = [
        'site_id', 'date', 'title', 'status', 'description','type', 'zone', 'responsable', 'status', 'is_critical'
    ];

    public function site()
    {
        return $this->belongsTo(Site::class);
    }
}
