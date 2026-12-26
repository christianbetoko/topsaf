<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Newsletter extends Model
{
    protected $fillable = ['subject', 'body', 'image', 'sent_at'];

    protected $casts = ['sent_at' => 'datetime'];

    /** Abonnés qui n'ont pas encore reçu cette lettre. */
    public function remaining(): Builder
    {
        return NewletterSubscriber::whereNotNull('email')
            ->whereNotIn('id', DB::table('newsletter_deliveries')->where('newsletter_id', $this->id)->select('subscriber_id'));
    }

    /** Texte de la lettre, avec les styles en ligne exigés par les messageries. */
    public function html(): string
    {
        return strtr($this->body, [
            '<p>' => '<p style="margin:0 0 14px;">',
            '<h2>' => '<h2 style="margin:24px 0 10px; font-size:21px; line-height:1.3; color:#0a1f44;">',
            '<h3>' => '<h3 style="margin:20px 0 8px; font-size:18px; line-height:1.3; color:#0a1f44;">',
            '<ul>' => '<ul style="margin:0 0 14px; padding-left:22px;">',
            '<ol>' => '<ol style="margin:0 0 14px; padding-left:22px;">',
            '<a ' => '<a style="color:#0846a8; font-weight:bold;" ',
        ]);
    }

    public function deliveredCount(): int
    {
        return DB::table('newsletter_deliveries')->where('newsletter_id', $this->id)->count();
    }
}
