<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Pages vues par jour et par adresse, sans rien savoir du visiteur. */
class PageView extends Model
{
    public $timestamps = false;

    protected $guarded = [];

    protected $casts = ['views' => 'integer'];
}
