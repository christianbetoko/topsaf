<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SlideResource\Pages;
use App\Filament\Support\Fields;
use App\Models\Slide;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Section;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\ToggleColumn;

class SlideResource extends Resource
{
    protected static ?string $model = Slide::class;

    protected static ?string $modelLabel = 'image du slider';

    protected static bool $hasTitleCaseModelLabel = false;

    protected static ?string $pluralModelLabel = 'Slider d’accueil';

    protected static ?string $navigationIcon = 'heroicon-o-photo';
    protected static ?string $navigationGroup = 'Site & identité';
    protected static ?int $navigationSort = 2;
    
    protected static ?string $navigationLabel = 'Slider d’accueil';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Texte sur l’image')
                    ->icon('heroicon-o-document-text')
                    ->description('La première image du slider se règle dans « Pages du site », Accueil. Celles-ci viennent ensuite.')
                    ->schema([
                        TextInput::make('title')
                            ->label('Titre')
                            ->maxLength(255),

                        Textarea::make('description')
                            ->label('Description courte')
                            ->rows(3)
                            ->autosize()
                            ->maxLength(1000),
                    ])->columnSpan(2),

                Section::make('Statut')
                    ->icon('heroicon-o-eye')
                    ->schema([
                        Toggle::make('is_active')
                            ->label('Visible sur le site')
                            ->default(true)
                            ->inline(false),
                    ])->columnSpan(1),

                Section::make('Médias')
                    ->icon('heroicon-o-photo')
                    ->schema([
                        FileUpload::make('image')
                            ->label('Grande photo')
                            ->image()
                            ->imageEditor()
                            ->imageResizeMode('contain')
                            ->imageResizeTargetWidth('1920')
                            ->imageResizeTargetHeight('1920')
                            ->imageResizeUpscale(false)
                            ->helperText('Photo horizontale d’au moins 1600 pixels de large. Le sujet doit être plutôt à droite : le texte est à gauche. Une image de moins de 1000 pixels est montrée entière, à côté du texte.'),
                        
                        Fields::web('video_url', 'Lien vidéo'),
                    ])->columnSpan(2),

                Section::make('Bouton d\'action (CTA)')
                    ->icon('heroicon-o-cursor-arrow-rays')
                    ->schema([
                        TextInput::make('text_button')
                            ->label('Texte du bouton')
                            ->placeholder('En savoir plus')
                            ->maxLength(60),
                        
                        Fields::web('url', 'Lien du bouton', '/formations ou https://…'),
                    ])->columns(2)->columnSpanFull(),
            ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Aperçu'),

                TextColumn::make('title')
                    ->label('Titre')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('text_button')
                    ->label('Bouton')
                    ->badge()
                    ->color('gray'),

                ToggleColumn::make('is_active')
                    ->label('Actif'),

                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->striped()
            ->defaultSort(fn ($query) => $query->orderBy('position')->orderByDesc('id'))
            ->reorderable('position')
            ->paginated(false)
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Visibilité'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSlides::route('/'),
            'create' => Pages\CreateSlide::route('/create'),
            'edit' => Pages\EditSlide::route('/{record}/edit'),
        ];
    }
}
