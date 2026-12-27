<?php

namespace App\Models;

use App\Support\PageCatalog;
use App\Support\Pages;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class Page extends Model
{
    protected $fillable = ['key', 'slug', 'title', 'lead', 'icon', 'image', 'seo_title', 'seo_description', 'content', 'blocks', 'english', 'menu', 'in_footer', 'is_active'];

    protected $casts = ['content' => 'array', 'blocks' => 'array', 'english' => 'array', 'in_footer' => 'boolean', 'is_active' => 'boolean'];

    protected static function booted(): void
    {
        // L'adresse vient du titre et ne change plus ensuite
        static::creating(function (self $page) {
            $base = $page->slug ?: (Str::slug($page->title) ?: 'page');
            $page->slug = $base;
            for ($n = 2; static::where('slug', $page->slug)->exists(); $n++) {
                $page->slug = $base.'-'.$n;
            }
        });
        static::deleting(fn (self $page) => $page->key === null);
        static::saved(fn () => Pages::forget());
        static::deleted(fn () => Pages::forget());
    }

    /** Crée la fiche des pages d'origine qui n'en ont pas encore ; ne modifie jamais une fiche existante. */
    public static function sync(): void
    {
        $known = static::whereNotNull('key')->pluck('key')->all();
        foreach (array_diff_key(PageCatalog::all(), array_flip($known)) as $key => $page) {
            static::create(['key' => $key, 'slug' => $key, 'title' => $page['title'], 'lead' => $page['lead'] ?? null, 'icon' => $page['icon']]);
        }
    }

    public function url(): ?string
    {
        if ($this->key === null) {
            return route('page', $this->slug);
        }

        return in_array($this->key, PageCatalog::WITHOUT_ADDRESS, true) || ! Route::has($this->key) ? null : route($this->key);
    }
}
