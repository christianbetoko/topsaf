<?php
namespace App\Filament\Resources;

use App\Filament\Resources\EventResource\Pages;
use App\Models\Event;
use App\Filament\Support\Fields;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class EventResource extends Resource
{
    protected static ?string $model = Event::class;

    protected static ?string $modelLabel = 'événement';

    protected static ?string $pluralModelLabel = 'Événements';

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    protected static ?string $navigationGroup = 'Activités';
    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Événements';

    public static function form(Form $form): Form
    {
        return $form->columns(3)->schema([
            Forms\Components\Group::make()->columnSpan(['lg' => 2])->schema([
                Forms\Components\Section::make('L’événement')->icon('heroicon-o-calendar-days')->schema([
                    Fields::title(Event::untitled()),
                    Fields::rich('description', 'Description', 'event'),
                ]),
                Fields::schedule('start_date'),
                Forms\Components\Section::make('Photos et vidéo')->icon('heroicon-o-photo')->schema([
                    Forms\Components\FileUpload::make('images')->label('Photos')->multiple()->image()->reorderable()->appendFiles()->panelLayout('grid')->live(),
                    Fields::web('video_url', 'Lien vidéo (YouTube ou Vimeo)'),
                ]),
                Forms\Components\Section::make('Réglages')->icon('heroicon-o-cog-6-tooth')->columns(2)->schema([
                    Forms\Components\Toggle::make('is_active')->label('Visible sur le site')->default(true)->inline(false),
                    Fields::slug(),
                ]),
            ]),
            Fields::previewColumn('event'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Titre')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('start_date')->label('Date')->date('d/m/Y')->placeholder('Sans date')->sortable(),

                Tables\Columns\TextColumn::make('countdown')->label('Échéance')->state(fn (Event $record) => $record->countdown())->badge()->color(fn (Event $record) => $record->isPast() ? 'gray' : 'success')->placeholder(''),

                Tables\Columns\TextColumn::make('location')->label('Lieu')->limit(30)->toggleable(),

                Tables\Columns\TextColumn::make('slug')
                    ->label('Slug')
                    ->toggleable(isToggledHiddenByDefault: true),

                // Affiche le nombre d'images dans la galerie
                Tables\Columns\TextColumn::make('images')
                    ->label('Photos')
                    ->state(fn (Event $record) => count(array_filter((array) $record->images))),

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Visible'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->striped()
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Filtrer par statut'),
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
            'index' => Pages\ListEvents::route('/'),
            'create' => Pages\CreateEvent::route('/create'),
            'edit' => Pages\EditEvent::route('/{record}/edit'),
        ];
    }
}
