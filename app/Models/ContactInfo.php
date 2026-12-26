<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class ContactInfo extends Model
{
    use HasFactory;
    protected $fillable = [
        'address',
        'phone',
        'email',
        'name',
        'whatsapp',
        'is_general',
        'is_active',
    ];

    protected $casts = [
        'is_general' => 'boolean',
        'is_active' => 'boolean',
    ];

    /** Contacts en ligne. Le tri se fait ici : le site marche aussi avant la migration. */
    public static function online(): Collection
    {
        return static::orderBy('id')->get()->filter(fn (self $info) => ($info->is_active ?? true) && (filled($info->phone) || filled($info->whatsapp) || filled($info->email) || filled($info->address)))->values();
    }

    /** Contact général de l'entreprise, affiché en haut et en bas du site. */
    public static function general(): ?self
    {
        $online = static::online();

        return $online->first(fn (self $info) => $info->is_general && filled($info->whatsappNumber())) ?? $online->firstWhere('is_general', true) ?? $online->first(fn (self $info) => filled($info->phone));
    }

    public function whatsappNumber(): ?string
    {
        return $this->whatsapp ?: $this->phone;
    }
}
