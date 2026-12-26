<?php

namespace App\Models;

use App\Models\Concerns\HasOptionalTitle;
use App\Models\Concerns\HasSchedule;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;
    use HasOptionalTitle;
    use HasSchedule;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'video_url',
        'images',
        'is_active',
        'start_date',
        'end_date',
        'start_time',
        'location',
    ];
    protected $casts = [
        'images' => 'array',
        'is_active' => 'boolean',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public static function untitled(): string
    {
        return 'Événement';
    }
}
