<?php

namespace App\Support;

use App\Models\Address;
use App\Models\Page;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

/**
 * Contenu d'une page prêt à afficher.
 * En anglais : la version anglaise saisie, sinon le français (traduit ensuite par le dictionnaire du site).
 * Un champ vidé dans l'administration reste vide : la page masque alors la partie concernée.
 */
class PageContent
{
    public function __construct(public readonly string $key, private readonly array $defaults, private readonly ?Page $row)
    {
    }

    public function title(): string
    {
        return $this->own('title') ?: $this->defaults['title'];
    }

    public function lead(): ?string
    {
        return $this->own('lead');
    }

    public function icon(): string
    {
        return $this->row?->icon ?: $this->defaults['icon'];
    }

    public function image(): string
    {
        return $this->row?->image ? asset('storage/'.$this->row->image) : self::photo($this->defaults['image']);
    }

    public function url(): ?string
    {
        return $this->row ? $this->row->url() : route($this->key);
    }

    public function seoTitle(): ?string
    {
        if ($this->row?->seo_title) {
            return $this->row->seo_title;
        }

        return $this->key === 'page' || ($this->key !== 'home' && $this->title() !== $this->defaults['title']) ? $this->title().' - TOP SANTÉ FUKANG' : null;
    }

    public function seoDescription(): ?string
    {
        return $this->row?->seo_description ?: ($this->key === 'page' ? $this->lead() : null);
    }

    /** Texte simple. */
    public function text(string $field): ?string
    {
        $value = $this->value($field);

        return is_string($value) && trim($value) !== '' ? $this->fill($value) : null;
    }

    /** Texte mis en forme : balises dangereuses retirées, liens internes adaptés à la langue. */
    public function html(string $field): ?HtmlString
    {
        $value = $this->text($field);

        return $value === null ? null : self::rich($value);
    }

    public function photoOf(string $field): string
    {
        $value = $this->row?->content[$field] ?? null;

        return $value ? asset('storage/'.$value) : self::photo($this->defaults['content'][$field]);
    }

    /** Liste d'éléments (repères, étapes, questions…). */
    public function list(string $field): array
    {
        return $this->fill(array_values(array_filter((array) $this->value($field), 'is_array')));
    }

    /** @return PageContent[] Pages proposées en bas de page */
    public function explore(): array
    {
        $keys = array_intersect((array) ($this->row?->content['explore'] ?? $this->defaults['explore'] ?? []), array_keys(PageCatalog::linkable()));

        return array_map(fn ($key) => Pages::get($key), array_slice(array_values($keys), 0, 3));
    }

    /** Sections ajoutées dans l'administration, au-dessus ou en dessous du contenu de la page. */
    public function blocks(string $place): array
    {
        $blocks = English::active() && ! empty($this->row?->english['blocks']) ? $this->row->english['blocks'] : ($this->row?->blocks ?? []);

        return $this->fill(array_values(array_filter($blocks, fn ($block) => is_array($block['data'] ?? null) && ($block['data']['place'] ?? 'after') === $place)));
    }

    public static function rich(string $html): HtmlString
    {
        $html = (string) str($html)->sanitizeHtml();

        return new HtmlString(preg_replace_callback('~href="(/(?!/)[^"]*)"~', fn ($m) => 'href="'.e(url(html_entity_decode($m[1]))).'"', $html));
    }

    /** Ancien texte simple ou texte mis en forme : toujours du HTML. */
    public static function markup(string $text): string
    {
        return preg_match('~</?(p|div|br|h[1-6]|ul|ol|li|strong|em|b|i|u|a|blockquote|table|span)\b~i', $text) ? $text : '<p>'.nl2br(e($text), false).'</p>';
    }

    /** Description saisie dans l'administration, prête à afficher sans risque. */
    public static function prose(?string $text): ?HtmlString
    {
        return blank($text) ? null : self::rich(self::markup($text));
    }

    /** Début d'une description, sans mise en forme. */
    public static function excerpt(?string $text, int $length = 130): string
    {
        return Str::limit(trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags(str_replace('<', ' <', (string) $text)), ENT_QUOTES | ENT_HTML5))), $length);
    }

    /** Adresse d'un lien saisi : page du site, site extérieur, e-mail ou téléphone. */
    public static function link(?string $url): ?string
    {
        $url = trim((string) $url);

        return match (true) {
            preg_match('~^/(?!/)~', $url) === 1 => url($url),
            preg_match('~^(https?://|mailto:|tel:)~i', $url) === 1 => $url,
            default => null,
        };
    }

    public static function photo(string $name): string
    {
        return asset('assets/img/photos/'.$name.'.webp');
    }

    private function own(string $field): ?string
    {
        $value = (English::active() ? ($this->row?->english[$field] ?? null) : null) ?: ($this->row ? $this->row->{$field} : ($this->defaults[$field] ?? null));

        return filled($value) ? $this->fill($value) : null;
    }

    private function value(string $field): mixed
    {
        if (English::active() && filled($this->row?->english['content'][$field] ?? null)) {
            return $this->row->english['content'][$field];
        }
        $content = $this->row?->content ?? [];

        return array_key_exists($field, $content) ? $content[$field] : ($this->defaults['content'][$field] ?? null);
    }

    /** Repères utilisables dans tous les textes : {adresses}, {annee}, {email}. */
    private function fill(mixed $value): mixed
    {
        if (is_array($value)) {
            return array_map($this->fill(...), $value);
        }
        if (! is_string($value) || ! str_contains($value, '{')) {
            return $value;
        }

        return strtr($value, [
            '{adresses}' => (string) (str_contains($value, '{adresses}') ? Address::where('is_active', true)->count() : ''),
            '{annee}' => date('Y'),
            '{email}' => str_contains($value, '{email}') ? Emails::inbox() : '',
        ]);
    }
}
