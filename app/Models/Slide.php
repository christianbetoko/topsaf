<?php

namespace App\Models;

use App\Support\PageContent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class Slide extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'image',
        'description',
        'url',
        'video_url',
        'text_button',
        'is_active',
        'position',
    ];

    /** Images du slider dans l'ordre choisi ; les nouvelles d'abord. Une même image n'est montrée qu'une fois. */
    public static function online(int $count = 8): Collection
    {
        return static::where('is_active', true)->orderByDesc('id')->get()->sortBy(fn (self $slide) => $slide->position ?? 0)
            ->unique(fn (self $slide) => $slide->image ?: 'slide-'.$slide->id)->take($count)->values();
    }

    public function photo(): string
    {
        return $this->image ? asset('storage/'.$this->image) : PageContent::photo('salle');
    }

    /** Logo ou petite image : montrée entière à côté du texte, car agrandie elle serait floue. */
    public function isSmall(): bool
    {
        $size = $this->image ? @getimagesize(Storage::disk('public')->path($this->image)) : false;

        return $size !== false && $size[0] < 1000;
    }
}
