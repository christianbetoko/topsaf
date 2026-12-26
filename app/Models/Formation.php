<?php

namespace App\Models;

use App\Models\Concerns\HasOptionalTitle;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Formation extends Model
{
    use HasFactory;
    use HasOptionalTitle;

    protected $fillable = [
        'title',
        'description',
        'image',
        'is_active',
        'subtitle',
        'location',
        'instructor',
        'duration',
        'price',
        'code',
        'slug',
        'video_url',
        'start_date',
        'end_date'
    ];
    public function inscriptions()
    {
        return $this->hasMany(InscriptionFormation::class);
    }

    public static function untitled(): string
    {
        return 'Formation';
    }
}
