<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InscriptionConference extends Model
{
    use HasFactory;
    protected $fillable = [
        'prenom',
        'nom',
        'postnom',
        'sexe',
        'email',
        'telephone',
        'adresse',
        'nom_parrain',
        'postnom_parrain',
        'whatsapp_parrain',
        'code_parrain',
        'conference_id'
    ];
    
     public function conference()
    {
        return $this->belongsTo(Conference::class);
    }

    /** Nom complet du parrain, s'il est indiqué */
    public function sponsor(): string
    {
        return trim($this->nom_parrain.' '.$this->postnom_parrain);
    }
}
