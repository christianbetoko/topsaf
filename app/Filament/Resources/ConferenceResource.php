<?php
namespace App\Filament\Resources;

use App\Filament\Resources\ConferenceResource\Pages;
use App\Models\Conference;
use App\Filament\Support\Fields;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ConferenceResource extends Resource
{
    protected static ?string $model = Conference::class;

    protected static ?string $modelLabel = 'conférence';

    protected static ?string $pluralModelLabel = 'Conférences';

    protected static ?string $navigationIcon = 'heroicon-o-presentation-chart-bar';
    protected static ?string $navigationGroup = 'Activités';
    protected static ?int $navigationSort = 2;
    protected static ?string $navigationLabel = 'Conférences';

    public static function form(Form $form): Form
    {
        return $form->columns(3)->schema([
            Forms\Components\Group::make()->columnSpan(['lg' => 2])->schema([
                Forms\Components\Section::make('La conférence')->icon('heroicon-o-presentation-chart-bar')->schema([
                    Fields::title(Conference::untitled()),
                    Fields::rich('description', 'Description', 'conference'),
                    Forms\Components\TextInput::make('price')->label('Prix')->placeholder('Ex : 50 USD ou Gratuit')->maxLength(255)->live(onBlur: true),
                ]),
                Fields::schedule('_date'),
                Forms\Components\Section::make('Photos et vidéo')->icon('heroicon-o-photo')->schema([
                    Forms\Components\FileUpload::make('image')->label('Photo')->image()->imageEditor()->live(),
                    Fields::web('video_url', 'Lien vidéo (YouTube ou Vimeo)'),
                ]),
                Forms\Components\Section::make('Réglages')->icon('heroicon-o-cog-6-tooth')->columns(2)->schema([
                    Forms\Components\Toggle::make('is_active')->label('Visible sur le site')->default(true)->inline(false),
                    Fields::slug(),
                ]),
            ]),
            Fields::previewColumn('conference'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('Aperçu')
                    ->circular(),
                
                Tables\Columns\TextColumn::make('title')
                    ->label('Titre')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('_date')
                    ->label('Date')
                    ->date('d M Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('countdown')->label('Échéance')->state(fn (Conference $record) => $record->countdown())->badge()->color(fn (Conference $record) => $record->isPast() ? 'gray' : 'success')->placeholder('Sans date'),

                Tables\Columns\TextColumn::make('location')
                    ->label('Lieu')
                    ->limit(30)
                    ->searchable(),

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Visible'),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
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
            'index' => Pages\ListConferences::route('/'),
            'create' => Pages\CreateConference::route('/create'),
            'edit' => Pages\EditConference::route('/{record}/edit'),
        ];
    }
}
