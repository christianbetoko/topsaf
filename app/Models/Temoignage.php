<?php

namespace App\Models;

use App\Models\Concerns\HasOptionalTitle;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Temoignage extends Model
{
    use HasFactory;
    use HasOptionalTitle;

    protected $fillable = [
        'name',
        'slug',
        'job',
        'company',
        'facebook',
        'twitter',
        'linkedin',
        'instagram',
        'tiktok',
        'youtube',
        'website',


        'content',
        'youtube_url',

        'image',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public static function untitled(): string
    {
        return 'Témoignage';
    }

    public static function titleField(): string
    {
        return 'name';
    }
}
