<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Site extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'type', 'status', 'responsible_id', 'location', 'document'];


    public function responsible()
    {
        return $this->belongsTo(User::class, 'responsible_id');
    }

    public function incidents()
    {
        return $this->hasMany(Incident::class);
    }
    public function documents()
{
    return $this->hasMany(\App\Models\Document::class);
}

}
