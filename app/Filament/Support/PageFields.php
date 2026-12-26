<?php

namespace App\Filament\Support;

use App\Support\PageCatalog;
use App\Support\PageContent;
use Closure;
use Filament\Forms\Components\Builder;
use Filament\Forms\Components\Component;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;

/** Champs du formulaire « Pages du site », construits d'après le catalogue des pages. */
class PageFields
{
    private const LINK_HELP = 'Une page du site (/formations) ou une adresse complète (https://…).';

    /** @return Component[] Une section repliable par partie de la page */
    public static function parts(string $key, string $path, bool $photos = true): array
    {
        $parts = [];
        foreach (PageCatalog::all()[$key]['fields'] ?? [] as $title => $fields) {
            $inputs = [];
            foreach ($fields as $name => [$type, $label]) {
                if ($type !== 'image' || $photos) {
                    $inputs[] = self::input($type, "$path.$name", $label);
                }
            }
            if ($inputs) {
                $parts[] = Section::make($title)->schema($inputs)->columns(2)->collapsible()->collapsed($parts !== [])->compact();
            }
        }

        return $parts;
    }

    public static function icon(string $name = 'icon'): Select
    {
        return Select::make($name)->label('Icône')->options(PageCatalog::ICONS)->native(false)->searchable();
    }

    public static function photo(string $name, string $label): FileUpload
    {
        return FileUpload::make($name)->label($label)->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
            ->disk('public')->directory('pages')->maxSize(8192)
            ->imageResizeMode('contain')->imageResizeTargetWidth('1920')->imageResizeTargetHeight('1920')->imageResizeUpscale(false);
    }

    public static function link(string $name = 'url', string $label = 'Lien'): TextInput
    {
        return TextInput::make($name)->label($label)->maxLength(500)->helperText(self::LINK_HELP)
            ->rule(fn (): Closure => function (string $attribute, $value, Closure $fail) {
                if (filled($value) && ! str_starts_with($value, '#') && PageContent::link($value) === null) {
                    $fail('Le lien doit commencer par / ou par https://.');
                }
            });
    }

    /** Sections libres : l'équipe les ajoute, les déplace et les supprime. */
    public static function blocks(string $path): Builder
    {
        $common = fn (bool $tone = true) => array_filter([
            Select::make('place')->label('Emplacement')->options(['before' => 'Sous le bandeau du haut', 'after' => 'Après le contenu de la page'])->default('after')->selectablePlaceholder(false)->required(),
            $tone ? Select::make('tone')->label('Fond')->options(['plain' => 'Blanc', 'tint' => 'Bleu clair'])->default('plain')->selectablePlaceholder(false)->required() : null,
        ]);
        $title = fn () => TextInput::make('title')->label('Titre')->maxLength(150)->columnSpanFull();
        $button = fn () => [TextInput::make('button')->label('Texte du bouton')->maxLength(60)->requiredWith('url'), self::link('url', 'Lien du bouton')];

        return Builder::make($path)->hiddenLabel()->addActionLabel('Ajouter une section')->collapsible()->cloneable()->blockNumbers(false)->blockPickerColumns(2)
            ->blocks([
                Builder\Block::make('text')->label('Texte')->icon('heroicon-o-document-text')->columns(2)->schema([$title(), self::rich('html', 'Texte')->required(), ...$button(), ...$common()]),
                Builder\Block::make('photo')->label('Texte et photo')->icon('heroicon-o-photo')->columns(2)->schema([$title(), self::rich('html', 'Texte')->required(), self::photo('image', 'Photo')->required(), Select::make('side')->label('Côté de la photo')->options(['left' => 'À gauche', 'right' => 'À droite'])->default('left')->selectablePlaceholder(false), ...$button(), ...$common()]),
                Builder\Block::make('cards')->label('Liste avec icônes')->icon('heroicon-o-squares-2x2')->columns(2)->schema([$title(), Textarea::make('text')->label('Introduction')->rows(2)->maxLength(500)->columnSpanFull(), self::items('items', 'Éléments'), Select::make('look')->label('Présentation')->options(['cards' => 'Cartes', 'rows' => 'Lignes', 'panel' => 'Panneau bleu'])->default('cards')->selectablePlaceholder(false), ...$common()]),
                Builder\Block::make('steps')->label('Étapes numérotées')->icon('heroicon-o-list-bullet')->columns(2)->schema([$title()->required(), self::items('items', 'Étapes', false), self::photo('image', 'Photo (facultative)'), ...$common()]),
                Builder\Block::make('faq')->label('Questions et réponses')->icon('heroicon-o-question-mark-circle')->columns(2)->schema([$title(), self::questions('items', 'Questions'), ...$common()]),
                Builder\Block::make('gallery')->label('Photos')->icon('heroicon-o-camera')->columns(2)->schema([$title(), self::photo('images', 'Photos')->multiple()->reorderable()->appendFiles()->panelLayout('grid')->maxFiles(40)->required()->columnSpanFull(), ...$common()]),
                Builder\Block::make('video')->label('Vidéo')->icon('heroicon-o-play-circle')->columns(2)->schema([$title(), TextInput::make('video')->label('Lien YouTube ou Vimeo')->url()->required()->columnSpanFull(), ...$common()]),
                Builder\Block::make('quote')->label('Citation')->icon('heroicon-o-chat-bubble-left-right')->columns(2)->schema([Textarea::make('text')->label('Citation')->rows(3)->maxLength(600)->required()->columnSpanFull(), TextInput::make('author')->label('Auteur')->maxLength(150), ...$common()]),
            ]);
    }

    private static function input(string $type, string $path, string $label): Component
    {
        return match ($type) {
            'area' => Textarea::make($path)->label($label)->rows(3)->maxLength(1000)->columnSpanFull(),
            'rich' => self::rich($path, $label),
            'image' => self::photo($path, $label)->helperText('Laissez vide pour garder la photo d’origine.'),
            'cards' => self::items($path, $label),
            'steps', 'dates' => self::items($path, $label, false, $type === 'dates' ? 'Année' : 'Titre'),
            'faq' => Repeater::make($path)->label($label)->columnSpanFull()->columns(2)->collapsible()->collapsed()->addActionLabel('Ajouter un thème')
                ->itemLabel(fn (array $state) => $state['title'] ?? null)
                ->schema([TextInput::make('title')->label('Thème')->required()->maxLength(150), self::icon(), self::questions('items', 'Questions')]),
            'chapters' => Repeater::make($path)->label($label)->columnSpanFull()->collapsible()->collapsed()->addActionLabel('Ajouter un article')
                ->itemLabel(fn (array $state) => $state['title'] ?? null)
                ->schema([TextInput::make('title')->label('Titre')->required()->maxLength(150), self::rich('html', 'Texte')->required()]),
            default => TextInput::make($path)->label($label)->maxLength(255),
        };
    }

    private static function rich(string $path, string $label): RichEditor
    {
        return RichEditor::make($path)->label($label)->toolbarButtons(['bold', 'italic', 'h3', 'bulletList', 'orderedList', 'blockquote', 'link', 'undo', 'redo'])->maxLength(30000)->columnSpanFull();
    }

    private static function items(string $path, string $label, bool $link = true, string $title = 'Titre'): Repeater
    {
        return Repeater::make($path)->label($label)->columnSpanFull()->columns(2)->collapsible()->collapsed()->reorderable()->addActionLabel('Ajouter')->maxItems(12)
            ->itemLabel(fn (array $state) => $state['title'] ?? null)
            ->schema(array_filter([
                self::icon(),
                TextInput::make('title')->label($title)->required()->maxLength(120),
                Textarea::make('text')->label('Texte')->rows(2)->maxLength(500)->columnSpanFull(),
                $link ? self::link()->columnSpanFull() : null,
            ]));
    }

    private static function questions(string $path, string $label): Repeater
    {
        return Repeater::make($path)->label($label)->columnSpanFull()->collapsible()->collapsed()->addActionLabel('Ajouter une question')
            ->itemLabel(fn (array $state) => $state['title'] ?? null)
            ->schema([TextInput::make('title')->label('Question')->required()->maxLength(200), self::rich('html', 'Réponse')->required()]);
    }
}
