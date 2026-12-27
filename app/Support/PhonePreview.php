<?php

namespace App\Support;

use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\Conference;
use App\Models\Event;
use App\Models\Formation;
use App\Models\Product;
use Filament\Forms\Get;
use Illuminate\Support\Carbon;
use Illuminate\Support\HtmlString;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

/** Aperçu d'un contenu en cours de saisie, avec la vraie feuille de style du site. */
class PhonePreview
{
    public static function draw(string $type, Get $get): HtmlString
    {
        $data = match ($type) {
            'event' => self::activity(new Event, 'start_date', 'calendar', $get),
            'conference' => self::activity(new Conference, '_date', 'mic', $get) + ['button' => 'S’inscrire'],
            'article' => [
                'title' => $get('title') ?: Article::untitled(), 'icon' => 'news', 'image' => self::image($get('image')), 'lead' => $get('excerpt'), 'html' => $get('content'),
                'tag' => ArticleCategory::find($get('article_category_id'))?->name,
                'facts' => ['calendar' => Carbon::parse($get('published_at') ?: now('Africa/Kinshasa'))->translatedFormat('j F Y')],
            ],
            'formation' => [
                'title' => $get('title') ?: Formation::untitled(), 'icon' => 'cap', 'image' => self::image($get('image')), 'html' => $get('description'), 'button' => 'S’inscrire',
                'facts' => ['calendar' => collect([$get('start_date'), $get('end_date')])->filter()->map(fn ($date) => Carbon::parse($date)->translatedFormat('j F Y'))->implode(' – '), 'clock' => $get('duration'), 'pin' => $get('location'), 'user' => $get('instructor'), 'tag' => $get('price')],
            ],
            'product' => [
                'title' => $get('name') ?: Product::untitled(), 'icon' => 'leaf', 'image' => self::image($get('images')), 'html' => $get('description'), 'button' => 'Commander sur WhatsApp', 'pack' => true,
                'price' => is_numeric($get('price')) ? (new Product(['price' => $get('price'), 'devise' => $get('devise')]))->priceLabel() : null,
            ],
            'enterprise' => [
                'title' => $get('name') ?: 'TOP SANTÉ FUKANG', 'icon' => 'users', 'image' => PageContent::photo('ceremonie'), 'lead' => $get('about'), 'slogan' => $get('slogan'), 'html' => $get('description'),
                'mission' => $get('mission'), 'vision' => $get('vision'),
            ],
        };

        $document = view('filament.phone-screen', $data + ['image' => null, 'facts' => [], 'tag' => null, 'button' => null, 'price' => null, 'lead' => null, 'slogan' => null, 'mission' => null, 'vision' => null, 'pack' => false])->render();

        return new HtmlString(view('filament.phone', ['document' => $document])->render());
    }

    private static function activity(Event|Conference $item, string $start, string $icon, Get $get): array
    {
        $item->forceFill([$start => $get($start) ?: null, 'end_date' => $get('end_date') ?: null, 'start_time' => $get('start_time') ? substr($get('start_time'), 0, 5) : null]);

        return [
            'title' => $get('title') ?: $item::untitled(), 'icon' => $icon, 'tag' => $item->countdown(), 'image' => self::image($get('image') ?: $get('images')), 'html' => $get('description'),
            'facts' => ['calendar' => $item->dateLabel(), 'pin' => $get('location'), 'tag' => $get('price')],
        ];
    }

    /** Première photo : déjà enregistrée ou en cours d'envoi. */
    private static function image(mixed $state): ?string
    {
        $file = is_array($state) ? reset($state) : $state;
        try {
            return match (true) {
                $file instanceof TemporaryUploadedFile => $file->isPreviewable() ? $file->temporaryUrl() : null,
                is_string($file) && $file !== '' => asset('storage/'.$file),
                default => null,
            };
        } catch (\Throwable) {
            return null;
        }
    }
}
