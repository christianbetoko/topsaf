<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StatResource\Pages;
use App\Models\Stat;
use App\Support\Figures;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class StatResource extends Resource
{
    protected static ?string $model = Stat::class;

    protected static ?string $modelLabel = 'chiffre';

    protected static ?string $pluralModelLabel = 'Chiffres affichés sur le site';

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';
    protected static ?string $navigationGroup = 'Site & identité';
    protected static ?int $navigationSort = 3;
    
    protected static ?string $navigationLabel = 'Chiffres affichés sur le site';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Détails de la Statistique')
                    ->icon('heroicon-o-chart-bar')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Libellé / Nom')
                            ->required()
                            ->placeholder('Ex: Clients satisfaits')
                            ->maxLength(255),

                        Forms\Components\Select::make('source')
                            ->label('D’où vient ce chiffre ?')
                            ->options(Figures::SOURCES)
                            ->placeholder('Je le saisis moi-même')
                            ->live()
                            ->helperText('Choisissez une source pour afficher le vrai chiffre, mis à jour par le site.'),

                        Forms\Components\TextInput::make('value')
                            ->visible(fn (Forms\Get $get) => blank($get('source')))
                            ->label('Valeur numérique')
                            ->numeric()
                            ->default(0)
                            ->required()
                            ->minValue(0),

                        Forms\Components\Toggle::make('is_active')
                            ->label('Visible sur le site')
                            ->default(true)
                            ->inline(false),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Libellé')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('source')->label('Origine')->formatStateUsing(fn (string $state) => 'Réel : '.(Figures::SOURCES[$state] ?? $state))->placeholder('Saisi à la main'),

                Tables\Columns\TextColumn::make('value')
                    ->label('Valeur')
                    ->state(fn (Stat $record) => $record->shown())
                    ->badge() // Affiche la valeur dans un petit badge pour le style
                    ->color('primary')
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Statut')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->striped()
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Actif uniquement'),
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
            'index' => Pages\ListStats::route('/'),
            'create' => Pages\CreateStat::route('/create'),
            'edit' => Pages\EditStat::route('/{record}/edit'),
        ];
    }
}
