<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InscriptionFormationResource\Pages;
use App\Models\InscriptionFormation;
use App\Support\WhatsApp;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\ViewAction;

class InscriptionFormationResource extends Resource
{
    protected static ?string $model = InscriptionFormation::class;

    protected static ?string $pluralModelLabel = 'Inscriptions aux formations';

    protected static ?string $navigationIcon = 'heroicon-o-identification';
    protected static ?string $navigationGroup = 'Inscriptions';
    protected static ?int $navigationSort = 1;
    protected static ?string $modelLabel = 'Inscription à une formation';
    protected static ?string $navigationLabel = 'Formations';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Détails de l\'inscription')
                    ->icon('heroicon-o-academic-cap')
                    ->schema([
                        Forms\Components\Select::make('formation_id')->label('Type de formation')->relationship('formation', 'title')->placeholder('Non précisé')->columnSpanFull(),
                        Forms\Components\TextInput::make('prenom')->label('Prénom'),
                        Forms\Components\TextInput::make('nom')->label('Nom'),
                        Forms\Components\TextInput::make('postnom')->label('Post-nom'),
                        Forms\Components\TextInput::make('sexe')->label('Sexe'),
                        Forms\Components\DatePicker::make('date_naissance')->label('Date de naissance'),
                        Forms\Components\TextInput::make('telephone')->label('Contact WhatsApp'),
                        Forms\Components\TextInput::make('email')->label('Adresse e-mail'),
                        Forms\Components\TextInput::make('adresse')->label('Adresse')->columnSpanFull(),
                    ])->columns(2),
                Forms\Components\Section::make('Parrain')->icon('heroicon-o-users')->columns(2)->schema([
                    Forms\Components\TextInput::make('code_parrain')->label('Code parrain')->disabled(),
                    Forms\Components\TextInput::make('nom_parrain')->label('Nom')->disabled(),
                    Forms\Components\TextInput::make('postnom_parrain')->label('Post-nom')->disabled(),
                    Forms\Components\TextInput::make('whatsapp_parrain')->label('Contact WhatsApp')->disabled(),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nom')
                    ->label('Nom Complet')
                    ->formatStateUsing(fn ($record) => "{$record->prenom} {$record->nom} {$record->postnom}")
                    ->searchable(['prenom', 'nom', 'postnom']),
                Tables\Columns\TextColumn::make('formation.title') // Modifié ici : title
                    ->label('Formation')
                    ->placeholder('Non précisée')
                    ->sortable(),
                Tables\Columns\TextColumn::make('telephone')->label('Contact WhatsApp')->searchable()->icon('heroicon-m-chat-bubble-left-ellipsis')
                    ->url(fn ($record) => WhatsApp::url($record->telephone, 'Bonjour '.$record->prenom.', '), true),

                Tables\Columns\TextColumn::make('parrain')->label('Parrain')->state(fn ($record) => trim($record->code_parrain.' '.$record->sponsor()))->toggleable(),

                Tables\Columns\TextColumn::make('email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Inscrit le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->striped()
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('formation')
                    ->relationship('formation', 'title'), // Modifié ici : title
            ])
            ->actions([
                ViewAction::make(),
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
            'index' => Pages\ListInscriptionFormations::route('/'),
            'view' => Pages\ViewInscriptionFormation::route('/{record}'),
        ];
    }
}
