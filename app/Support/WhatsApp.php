<?php

namespace App\Support;

use App\Models\ContactInfo;

/** Numéros et boutons WhatsApp. */
class WhatsApp
{
    /** Forme attendue par les formulaires du site. */
    public const RULE = 'regex:/^\+?[\d\s().\/-]{8,20}$/';

    /** Premier numéro d'un texte, au format international : « 0999 873 169 » → « 243999873169 ». */
    public static function digits(?string $text): ?string
    {
        if (! preg_match('/(?:\+|00)?\s?\d(?:[\s().-]?\d){8,14}/', (string) $text, $match)) {
            return null;
        }
        $digits = preg_replace('/^00/', '', preg_replace('/\D/', '', $match[0]));

        return match (true) {
            strlen($digits) === 10 && $digits[0] === '0' => '243'.substr($digits, 1),
            strlen($digits) === 9 => '243'.$digits,
            // Numéro congolais suivi d'autres chiffres dans le texte
            str_starts_with($digits, '243') => substr($digits, 0, 12),
            default => $digits,
        };
    }

    public static function url(?string $number, string $message = 'Bonjour, je souhaite obtenir plus d’informations.'): ?string
    {
        $digits = self::digits($number);

        return $digits ? 'https://wa.me/'.$digits.'?text='.rawurlencode(English::t($message)) : null;
    }

    /** « +243 999 873 169 » */
    public static function pretty(?string $number): ?string
    {
        $digits = self::digits($number);

        return $digits ? '+'.trim(substr($digits, 0, 3).' '.implode(' ', str_split(substr($digits, 3), 3))) : null;
    }

    /** Bouton vers le contact général de l'entreprise. */
    public static function house(string $message = 'Bonjour, je souhaite obtenir plus d’informations.'): ?string
    {
        return self::url(ContactInfo::general()?->whatsappNumber(), $message);
    }
}
