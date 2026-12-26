<?php

namespace App\Support;

use App\Models\Page;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

/** Accès aux contenus des pages : ce qui est saisi dans l'administration, sinon le texte d'origine. */
class Pages
{
    private const BOX = 'site.pages';

    public static function get(string $key): PageContent
    {
        return new PageContent($key, PageCatalog::all()[$key], self::rows()->firstWhere('key', $key));
    }

    public static function custom(Page $page): PageContent
    {
        return new PageContent('page', ['title' => $page->title, 'icon' => 'leaf', 'image' => 'salle', 'explore' => ['about', 'formations', 'produits']], $page);
    }

    /** Page affichée, pour l'onglet du navigateur et les moteurs de recherche. */
    public static function current(): ?PageContent
    {
        $route = (string) request()->route()?->getName();
        if ($route === 'page') {
            $row = self::added()->firstWhere('slug', request()->route('slug'));

            return $row ? self::custom($row) : null;
        }

        return isset(PageCatalog::all()[$route]) ? self::get($route) : null;
    }

    /** Pages ajoutées et visibles, éventuellement pour un menu. */
    public static function added(?string $menu = null): Collection
    {
        return self::rows()->whereNull('key')->where('is_active', true)->when($menu, fn ($rows) => $rows->where('menu', $menu))->sortBy('title');
    }

    public static function forget(): void
    {
        app()->forgetInstance(self::BOX);
    }

    private static function rows(): Collection
    {
        if (! app()->bound(self::BOX)) {
            // La table n'existe pas tant que la migration n'a pas été lancée : le site montre alors les textes d'origine
            app()->instance(self::BOX, Schema::hasTable('pages') ? Page::all() : collect());
        }

        return app(self::BOX);
    }
}
