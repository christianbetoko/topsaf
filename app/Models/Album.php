<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Album extends Model
{
    protected $fillable = ['title', 'slug', 'description', 'taken_on', 'photos', 'is_active'];

    protected $casts = ['photos' => 'array', 'taken_on' => 'date', 'is_active' => 'boolean'];

    /** L'adresse de l'album vient de son titre et ne change plus ensuite. */
    protected static function booted(): void
    {
        static::creating(function (self $album) {
            $base = Str::slug($album->title) ?: 'album';
            $album->slug = $base;
            for ($n = 2; static::where('slug', $album->slug)->exists(); $n++) {
                $album->slug = $base.'-'.$n;
            }
        });
    }
}
