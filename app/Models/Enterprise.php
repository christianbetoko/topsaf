<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class Enterprise extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'about',
        'slogan',
        'description',
        'historique',
        'mission',
        'vision',
        'logo',
        'logo_sans_fond',
        'logo2',
    ];

    /** Fiche affichée sur le site : la dernière modifiée, s'il en existe plusieurs. */
    public static function current(): ?self
    {
        return static::orderByDesc('updated_at')->orderByDesc('id')->first();
    }

    /** Fichiers d'origine, trop petits pour être nets : le site montre leur version vectorielle. */
    private const REDRAWN = [
        '5086350286983ff2d474e00495c7742b' => 'topsaf',
        'cb9d5354cf8efd1bff8ba2679aa3189d' => 'topsaf',
        '66d828e2ecda0890f3ef1d5c5fda1e1a' => 'fukang',
    ];

    /** Adresse d'un logo : un nouveau fichier envoyé dans l'administration est affiché tel quel. */
    public static function logoUrl(?self $enterprise, string $field = 'logo'): string
    {
        $default = $field === 'logo2' ? 'fukang' : 'topsaf';
        $file = $enterprise?->{$field};
        if ($file) {
            $disk = Storage::disk('public');
            $hash = Cache::remember('logo:'.$file, now()->addDay(), fn () => $disk->exists($file) ? md5($disk->get($file)) : '');
            if ($hash !== '' && ! isset(self::REDRAWN[$hash])) {
                return asset('storage/'.$file);
            }
            $default = self::REDRAWN[$hash] ?? $default;
        }

        return asset('assets/img/'.$default.'.svg');
    }
}
