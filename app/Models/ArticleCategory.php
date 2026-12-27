<?php

namespace App\Models;

use App\Models\Concerns\HasOptionalTitle;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ArticleCategory extends Model
{
    use HasOptionalTitle;

    protected $fillable = ['name', 'slug'];

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }

    public static function untitled(): string
    {
        return 'Catégorie';
    }

    public static function titleField(): string
    {
        return 'name';
    }
}
