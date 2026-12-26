<?php

namespace App\Support;

/**
 * Version anglaise du site public (/en/…). Le français reste la langue d'écriture des pages ;
 * lang/english.json donne la traduction de chaque texte. Un texte absent du fichier reste en français.
 * Dans une clé, « # » remplace n'importe quel nombre et « * » n'importe quel texte.
 */
class English
{
    /** Relevé des textes sans traduction, pour les outils et les tests. */
    public static ?array $missing = null;

    private static ?array $words = null;

    /** Clés avec « * », sous forme d'expressions régulières. */
    private static array $patterns = [];

    public static function active(): bool
    {
        return app()->getLocale() === 'en';
    }

    /** Traduit un texte simple si la page est en anglais. */
    public static function t(string $text): string
    {
        return self::active() ? self::text($text) : $text;
    }

    /** Traduit les textes d'une page sans toucher aux balises, aux scripts ni à l'état de Livewire. */
    public static function html(string $html): string
    {
        $parts = preg_split('~(<!--.*?-->|<(?:script|style|textarea)\b.*?</(?:script|style|textarea)>|<[a-z/!](?:[^>"\']++|"[^"]*+"|\'[^\']*+\')*+>)~is', $html, -1, PREG_SPLIT_DELIM_CAPTURE);
        if ($parts === false) {
            return $html;
        }
        foreach ($parts as $i => $part) {
            if ($i % 2 === 0) {
                $parts[$i] = trim($part) === '' ? $part : self::fragment($part);
            } elseif (preg_match('/^<(?!!--|script|style)/i', $part)) {
                $parts[$i] = preg_replace_callback('/(\s(?:placeholder|aria-label|title|alt|content|data-caption|data-title|data-share)=")([^"]+)"/', fn ($m) => $m[1].self::fragment($m[2]).'"', $part) ?? $part;
            }
        }

        return implode('', $parts);
    }

    private static function fragment(string $part): string
    {
        preg_match('/^(\s*)(.*?)(\s*)$/su', $part, $m);
        if (! isset($m[2]) || ! preg_match('/\p{L}{2}/u', $m[2])) {
            return $part;
        }
        $text = html_entity_decode($m[2], ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $english = self::text($text);

        return $english === $text ? $part : $m[1].e($english).$m[3];
    }

    private static function text(string $text): string
    {
        $words = self::$words ??= self::load();
        $key = self::key($text);
        if (isset($words[$key])) {
            return $words[$key];
        }
        // Même phrase avec d'autres nombres
        if (preg_match_all('/\d+(?:[\s.,\x{202f}]\d+)*/u', $key, $numbers)) {
            $pattern = preg_replace('/\d+(?:[\s.,\x{202f}]\d+)*/u', '#', $key);
            if (isset($words[$pattern])) {
                return preg_replace_callback('/#/', function () use (&$numbers) {
                    return array_shift($numbers[0]);
                }, $words[$pattern]);
            }
        }
        foreach (self::$patterns as $pattern => $english) {
            if (preg_match($pattern, $key, $m)) {
                return str_replace('*', self::text($m[1]), $english);
            }
        }
        // Titre d'onglet ou objet d'e-mail signé
        if (preg_match('/^(.+)( - top santé fukang)$/iu', $text, $m)) {
            return self::text($m[1]).$m[2];
        }
        if (self::$missing !== null) {
            self::$missing[$key] = true;
        }

        return $text;
    }

    private static function load(): array
    {
        $words = [];
        foreach (json_decode((string) @file_get_contents(lang_path('english.json')), true) ?: [] as $french => $english) {
            if (str_contains($french, '*')) {
                self::$patterns['~^'.str_replace('\*', '(.+)', preg_quote(self::key($french), '~')).'$~u'] = $english;
            } else {
                $words[self::key($french)] = $english;
            }
        }

        return $words;
    }

    private static function key(string $text): string
    {
        return trim(preg_replace('/[\s\x{00a0}]+/u', ' ', str_replace('’', "'", $text)));
    }
}
