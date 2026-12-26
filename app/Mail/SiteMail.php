<?php

namespace App\Mail;

use App\Support\English;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Headers;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

/** Tous les e-mails du site : même mise en page, objet signé, adresse de réponse et version texte jointe. */
class SiteMail extends Mailable
{
    public function __construct(
        public string $page,
        public string $title,
        public array $content = [],
        public ?Address $answerTo = null,
        public ?string $leaveUrl = null,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: Str::squish($this->forTeam() ? $this->title : English::t($this->title)).' - Top Santé Fukang', replyTo: $this->answerTo ? [$this->answerTo] : []);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.'.$this->page, text: 'emails.text', with: [...$this->content, 'title' => $this->title, 'leaveUrl' => $this->leaveUrl]);
    }

    /** Un visiteur reçoit l'e-mail dans la langue de la page ; l'équipe, toujours en français. */
    protected function buildView(): array
    {
        $views = parent::buildView();
        if ($this->forTeam() || ! English::active()) {
            return $views;
        }
        [$html, $text] = array_values($views);
        $url = fn (string $view, array $data) => view($view, $data)->render();

        return [
            fn (array $data) => new HtmlString(English::html($url($html, $data))),
            fn (array $data) => new HtmlString(self::plain(English::html($url($html, array_diff_key($data, ['message' => 0]))))),
        ];
    }

    private function forTeam(): bool
    {
        return str_ends_with($this->page, '-team') || $this->page === 'newsletter-letter';
    }

    /** Lien « Se désabonner » de Gmail et d'Outlook. */
    public function headers(): Headers
    {
        return new Headers(text: $this->leaveUrl ? ['List-Unsubscribe' => '<'.$this->leaveUrl.'>'] : []);
    }

    /** Version texte, pour les messageries sans mise en forme et contre le classement en indésirable. */
    public static function plain(string $html): string
    {
        $html = preg_replace(['#<head.*?</head>#is', '#<div style="display:none.*?</div>#is', '/\s+/'], ['', '', ' '], $html);
        $html = preg_replace_callback('#<a [^>]*href="([^"]*)"[^>]*>(.*?)</a>#is', function ($m) {
            $label = trim(strip_tags($m[2]));
            $url = html_entity_decode($m[1]);

            return str_starts_with($url, 'http') && ! str_contains($url, $label) ? $label.' : '.$url : $label;
        }, $html);
        $html = preg_replace(['#<br\s*/?>#i', '#</(p|div|h1|h2|h3|li|tr|table)>#i', '#</td>#i', '#<li[^>]*>#i'], ["\n", "\n", ' ', '- '], $html);
        $lines = array_map(
            fn ($line) => trim(preg_replace('/[\s\x{00A0}]+/u', ' ', $line)),
            explode("\n", html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8')),
        );

        return trim(preg_replace("/\n{3,}/", "\n\n", implode("\n", $lines)))."\n";
    }
}
