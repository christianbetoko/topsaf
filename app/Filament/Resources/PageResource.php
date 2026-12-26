<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PageResource\Pages;
use App\Filament\Support\PageFields;
use App\Models\Page;
use App\Support\PageCatalog;
use Filament\Forms\Components\Actions;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-duplicate';

    protected static ?string $navigationGroup = 'Site & identité';

    protected static ?string $navigationLabel = 'Pages du site';

    protected static ?string $modelLabel = 'page';

    protected static ?int $navigationSort = -1;

    public static function form(Form $form): Form
    {
        $page = $form->getRecord();
        $key = $page?->key;
        $own = $key === null;
        // La page d'accueil et les textes communs n'ont pas de bandeau
        $banner = ! in_array($key, ['home', ...PageCatalog::WITHOUT_ADDRESS], true);
        $blocks = ! in_array($key, PageCatalog::WITHOUT_ADDRESS, true);

        return $form->schema([
            Tabs::make('page')->columnSpanFull()->persistTabInQueryString()->tabs(array_filter([
                Tabs\Tab::make('Contenu')->icon('heroicon-o-pencil-square')->columns(2)->schema([
                    ...($banner ? [
                        TextInput::make('title')->label('Titre de la page')->required()->maxLength(150),
                        PageFields::icon(),
                        Textarea::make('lead')->label('Phrase sous le titre')->rows(2)->maxLength(500)->columnSpanFull(),
                    ] : []),
                    ...($banner || $key === 'inscription' ? [PageFields::photo('image', 'Photo du bandeau')->helperText('Laissez vide pour garder la photo d’origine.')->columnSpanFull()] : []),
                    ...($own ? [
                        Toggle::make('is_active')->label('Visible sur le site')->default(true),
                        Toggle::make('in_footer')->label('Lien dans le pied de page'),
                        Select::make('menu')->label('Lien dans le menu')->options(PageCatalog::MENUS)->placeholder('Aucun'),
                    ] : PageFields::parts($key, 'content')),
                    ...($banner && ! $own && ! in_array($key, ['conditions', 'confidentialite'], true) ? [
                        Select::make('content.explore')->label('Pages proposées en bas (3 au plus)')->options(array_diff_key(PageCatalog::linkable(), [$key => 1]))->multiple()->maxItems(3)->columnSpanFull(),
                    ] : []),
                ]),
                $blocks ? Tabs\Tab::make('Sections ajoutées')->icon('heroicon-o-squares-plus')->schema([PageFields::blocks('blocks')]) : null,
                Tabs\Tab::make('Version anglaise')->icon('heroicon-o-language')->columns(2)->schema([
                    Actions::make([
                        Action::make('copy')->label('Copier le français pour le traduire')->icon('heroicon-o-document-duplicate')->color('gray')
                            ->requiresConfirmation()->modalDescription('La version anglaise saisie sur cette page sera remplacée par le texte français.')
                            ->action(function (Get $get, Set $set) use ($banner) {
                                foreach ([...($banner ? ['title', 'lead'] : []), 'content', 'blocks'] as $field) {
                                    $set('english.'.$field, $get($field));
                                }
                            }),
                    ])->columnSpanFull(),
                    ...($banner ? [
                        TextInput::make('english.title')->label('Titre de la page')->maxLength(150)->helperText('Un champ laissé vide reprend la traduction du site, ou le français.'),
                        Textarea::make('english.lead')->label('Phrase sous le titre')->rows(2)->maxLength(500),
                    ] : []),
                    ...($own ? [] : PageFields::parts($key, 'english.content', false)),
                    ...($blocks ? [\Filament\Forms\Components\Section::make('Sections ajoutées')->schema([PageFields::blocks('english.blocks')])->collapsible()->collapsed()->compact()] : []),
                ]),
                $blocks ? Tabs\Tab::make('Référencement')->icon('heroicon-o-magnifying-glass')->schema([
                    TextInput::make('seo_title')->label('Titre dans l’onglet et dans Google')->maxLength(100)->helperText('Laissez vide pour garder le titre de la page.'),
                    Textarea::make('seo_description')->label('Résumé dans Google')->rows(2)->maxLength(300),
                ]) : null,
            ])),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('id')
            ->paginated(false)
            ->columns([
                TextColumn::make('title')->label('Page')->searchable()->weight('bold')->description(fn (Page $record) => $record->url() ? parse_url($record->url(), PHP_URL_PATH) ?: '/' : 'Textes utilisés sur plusieurs pages'),
                TextColumn::make('kind')->label('Type')->badge()->state(fn (Page $record) => $record->key ? 'Page d’origine' : 'Page ajoutée')->color(fn (string $state) => $state === 'Page ajoutée' ? 'success' : 'gray'),
                IconColumn::make('is_active')->label('Visible')->boolean(),
                TextColumn::make('updated_at')->label('Modifiée le')->dateTime('d/m/Y H:i')->sortable(),
            ])
            ->actions([
                Tables\Actions\Action::make('open')->label('Voir')->icon('heroicon-o-arrow-top-right-on-square')->color('gray')->url(fn (Page $record) => $record->url(), true)->visible(fn (Page $record) => $record->url() !== null && $record->is_active),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()->visible(fn (Page $record) => $record->key === null),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPages::route('/'),
            'create' => Pages\CreatePage::route('/create'),
            'edit' => Pages\EditPage::route('/{record}/edit'),
        ];
    }
}
