<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasFactory;
    protected $fillable = [
        'nom',
        'categorie',
        'site_id',
        'description',
        'date_emission',
        'version',
        'statut',
        'auteur',
        'fichier', // le fichier uploadé
    ];
}
