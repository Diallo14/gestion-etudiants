<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
    // Les champs qu'on autorise à remplir
    protected $fillable = [
        'nom',
        'prenom', 
        'email',
        'telephone',
        'filiere',
        'niveau'
    ];
}