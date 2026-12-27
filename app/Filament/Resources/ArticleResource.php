<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ArticleResource\Pages;
use App\Filament\Support\Fields;
use App\Models\Article;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ArticleResource extends Resource
{
    protected static ?string $model = Article::class;

    protected static ?string $modelLabel = 'actualité';

    protected static ?string $pluralModelLabel = 'Actualités';

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';

    protected static ?string $navigationGroup = 'Contenus';

    protected static ?int $navigationSort = -1;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Form $form): Form
    {
        $photo = fn (Forms\Components\FileUpload $field) => $field->image()->directory('actualites')->imageResizeMode('contain')->imageResizeTargetWidth('1920')->imageResizeTargetHeight('1920')->imageResizeUpscale(false)->live();

        return $form->columns(3)->schema([
            Forms\Components\Group::make()->columnSpan(['lg' => 2])->schema([
                Forms\Components\Section::make('L’actualité')->icon('heroicon-o-newspaper')->schema([
                    Fields::title(Article::untitled()),
                    Forms\Components\Select::make('article_category_id')->label('Catégorie')->relationship('category', 'name')->searchable()->preload()->live()->placeholder('Sans catégorie')
                        ->createOptionForm([Forms\Components\TextInput::make('name')->label('Nom de la catégorie')->required()->maxLength(255)]),
                    Forms\Components\Textarea::make('excerpt')->label('Résumé')->rows(3)->autosize()->maxLength(1000)->live(onBlur: true)->helperText('Facultatif. Laissé vide, la liste montre le début du texte.'),
                    Fields::rich('content', 'Texte', 'article'),
                ]),
                Forms\Components\Section::make('Photos et vidéo')->icon('heroicon-o-photo')->schema([
                    $photo(Forms\Components\FileUpload::make('image')->label('Photo principale'))->imageEditor(),
                    $photo(Forms\Components\FileUpload::make('images')->label('Autres photos'))->multiple()->reorderable()->appendFiles()->panelLayout('grid'),
                    Fields::web('video_url', 'Lien vidéo (YouTube ou Vimeo)'),
                ]),
                Forms\Components\Section::make('Publication')->icon('heroicon-o-clock')->columns(2)->schema([
                    Forms\Components\Toggle::make('is_active')->label('Visible sur le site')->default(true)->helperText('Désactivez pour garder un brouillon.'),
                    Forms\Components\Toggle::make('is_featured')->label('À la une')->helperText('Placée en premier sur la page « Actualités ».'),
                    Forms\Components\DateTimePicker::make('published_at')->label('Date de publication')->timezone('Africa/Kinshasa')->seconds(false)->default(now())->live(onBlur: true)
                        ->helperText('Heure de Kinshasa. Une date à venir garde l’actualité cachée jusque-là.'),
                    Fields::slug(),
                ]),
            ]),
            Fields::previewColumn('article'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')->label('Photo'),
                Tables\Columns\TextColumn::make('title')->label('Titre')->searchable()->sortable()->wrap(),
                Tables\Columns\TextColumn::make('category.name')->label('Catégorie')->badge()->placeholder('Sans catégorie'),
                Tables\Columns\TextColumn::make('published_at')->label('Publication')->dateTime('d/m/Y H:i', 'Africa/Kinshasa')->sortable()
                    ->description(fn (Article $record) => $record->isScheduled() ? 'Programmée' : null),
                Tables\Columns\ToggleColumn::make('is_featured')->label('À la une'),
                Tables\Columns\ToggleColumn::make('is_active')->label('Visible'),
            ])
            ->striped()
            ->defaultSort('published_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('category')->label('Catégorie')->relationship('category', 'name'),
                Tables\Filters\TernaryFilter::make('is_active')->label('Visible'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('Aucune actualité')
            ->emptyStateDescription('Créez la première : elle apparaîtra à l’accueil et sur la page « Actualités ».');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListArticles::route('/'),
            'create' => Pages\CreateArticle::route('/create'),
            'edit' => Pages\EditArticle::route('/{record}/edit'),
        ];
    }
}
