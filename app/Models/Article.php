<?php

namespace App\Models;

use App\Models\Concerns\HasOptionalTitle;
use App\Support\PageContent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

/** Actualité. Une date de publication à venir la garde cachée jusqu'à ce jour. */
class Article extends Model
{
    use HasOptionalTitle;

    protected $fillable = ['article_category_id', 'title', 'slug', 'excerpt', 'content', 'image', 'images', 'video_url', 'is_active', 'is_featured', 'published_at'];

    protected $casts = ['images' => 'array', 'is_active' => 'boolean', 'is_featured' => 'boolean', 'published_at' => 'datetime'];

    protected static function booted(): void
    {
        static::saving(fn (self $article) => $article->published_at ??= now());
    }

    public static function untitled(): string
    {
        return 'Actualité';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ArticleCategory::class, 'article_category_id');
    }

    public function scopeOnline(Builder $query): void
    {
        $query->where('is_active', true)->where('published_at', '<=', now());
    }

    /** Le site reste ouvert entre l'envoi du code et la migration. */
    public static function ready(): bool
    {
        return Schema::hasTable('articles');
    }

    public static function recent(int $count): Collection
    {
        return self::ready() ? static::online()->with('category')->latest('published_at')->latest('id')->take($count)->get() : collect();
    }

    public function isScheduled(): bool
    {
        return (bool) $this->published_at?->isFuture();
    }

    public function dateLabel(): string
    {
        return $this->published_at->timezone('Africa/Kinshasa')->translatedFormat('j F Y');
    }

    /** Résumé saisi, sinon le début du texte. */
    public function summary(int $length = 160): string
    {
        return PageContent::excerpt($this->excerpt ?: $this->content, $length);
    }
}
