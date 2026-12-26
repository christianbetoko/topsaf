<?php

namespace App\Models;

use App\Support\Figures;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stat extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'value',
        'is_active',
        'source',
    ];
    protected $casts = [
        'is_active' => 'boolean',
        'value' => 'integer',
    ];

    /** Chiffre saisi à la main, ou compté par le site si une source est choisie. */
    public function shown(): int
    {
        return $this->source ? Figures::total($this->source) : (int) $this->value;
    }
}
