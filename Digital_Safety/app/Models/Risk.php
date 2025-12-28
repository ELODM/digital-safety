<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Risk extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',               // Type de risque (ex: Chimique)
        'category',           // Catégorie (ex: Sécurité)
        'location',           // Lieu du risque
        'raised_by',          // Nom de la personne
        'description',        // Description détaillée
        'gravity_index',      // Indice de gravité (entier 1-5)
        'probability_index',  // Indice de probabilité (entier 1-5)
        'criticality',        // Calculé automatiquement (ÉLEVÉE, Modérée, Faible)
        'attachment',         // Fichier PDF ou image joint
        'projet_id',          // Lien vers projet
    ];
}

// php artisan make:migration create_emergencies_table --create=emergencies
// php artisan make:controller IncidentController --resource --model=Incident      //
