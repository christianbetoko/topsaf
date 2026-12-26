<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InscriptionFormation extends Model
{
    use HasFactory;
    protected $fillable = [
        'prenom',
        'nom',
        'postnom',
        'sexe',
        'date_naissance',
        'email',
        'telephone',
        'adresse',
        'nom_parrain',
        'postnom_parrain',
        'whatsapp_parrain',
        'code_parrain',
        'formation_id',
    ];
    public function formation()
    {
        return $this->belongsTo(Formation::class);
    }

    /** Nom complet du parrain, s'il est indiqué */
    public function sponsor(): string
    {
        return trim($this->nom_parrain.' '.$this->postnom_parrain);
    }
}
