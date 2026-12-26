<?php

namespace App\Models;

use App\Models\Concerns\HasOptionalTitle;
use App\Models\Concerns\HasSchedule;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conference extends Model
{
    use HasFactory;
    use HasOptionalTitle;
    use HasSchedule;

    protected $fillable = [
        'title',
        'description',
        'image',
        'is_active',
        
        'location',
        
        
        'price',
        
        'slug',
        'video_url',
        '_date',
        'end_date',
        'start_time',
       
    ];
    protected $casts = [
        '_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
    ];
     public function inscriptions()
    {
        return $this->hasMany(InscriptionConference::class);
    }

    public static function untitled(): string
    {
        return 'Conférence';
    }

    public static function startField(): string
    {
        return '_date';
    }
}
