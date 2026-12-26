<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

/** Titre et adresse de page facultatifs : le site les complète, sans jamais créer deux adresses identiques. */
trait HasOptionalTitle
{
    abstract public static function untitled(): string;

    public static function titleField(): string
    {
        return 'title';
    }

    protected static function bootHasOptionalTitle(): void
    {
        static::saving(function (self $item) {
            $field = static::titleField();
            $item->{$field} = trim((string) $item->{$field}) ?: static::untitled();
            if ($item->exists && ! $item->isDirty('slug') && filled($item->slug)) {
                return;
            }
            $base = Str::limit(Str::slug($item->slug ?: $item->{$field}), 170, '') ?: Str::slug(static::untitled());
            $slug = $base;
            for ($n = 2; static::where('slug', $slug)->whereKeyNot($item->getKey())->exists(); $n++) {
                $slug = $base.'-'.$n;
            }
            $item->slug = $slug;
        });
    }
}
