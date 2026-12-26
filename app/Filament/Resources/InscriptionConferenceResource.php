<?php
namespace App\Filament\Resources;

use App\Filament\Resources\InscriptionConferenceResource\Pages;
use App\Models\InscriptionConference;
use App\Support\WhatsApp;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class InscriptionConferenceResource extends Resource
{
    protected static ?string $model = InscriptionConference::class;

    protected static ?string $modelLabel = 'inscription';

    protected static ?string $pluralModelLabel = 'Inscriptions aux conférences';

    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationGroup = 'Inscriptions';
    protected static ?int $navigationSort = 2;
    
    protected static ?string $navigationLabel = 'Conférences';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Détails de l\'inscription')
                    ->icon('heroicon-o-user-group')
                    ->description('Toutes les informations sont en lecture seule.')
                    ->schema([
                        Forms\Components\Select::make('conference_id')
                            ->relationship('conference', 'title')
                            ->label('Conférence concernée')
                            ->disabled(),

                        Forms\Components\TextInput::make('prenom')->label('Prénom')->disabled(),
                        Forms\Components\TextInput::make('nom')->label('Nom')->disabled(),
                        Forms\Components\TextInput::make('postnom')->label('Postnom')->disabled(),
                        Forms\Components\TextInput::make('sexe')->label('Sexe')->disabled(),
                        
                        Forms\Components\TextInput::make('email')->label('Email')->disabled(),
                        Forms\Components\TextInput::make('telephone')->label('Contact WhatsApp')->disabled(),
                        
                        Forms\Components\Textarea::make('adresse')
                            ->label('Adresse de résidence')
                            ->disabled()
                            ->columnSpanFull(),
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
                Tables\Columns\TextColumn::make('conference.title')
                    ->label('Conférence')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('full_name')
                    ->label('Nom Complet')
                    ->getStateUsing(fn ($record) => "{$record->prenom} {$record->nom} {$record->postnom}")
                    ->searchable(['prenom', 'nom', 'postnom']),

                Tables\Columns\TextColumn::make('email')
                    ->copyable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('telephone')->label('Contact WhatsApp')->searchable()->icon('heroicon-m-chat-bubble-left-ellipsis')
                    ->url(fn ($record) => WhatsApp::url($record->telephone, 'Bonjour '.$record->prenom.', '), true),

                Tables\Columns\TextColumn::make('parrain')->label('Parrain')->state(fn ($record) => trim($record->code_parrain.' '.$record->sponsor()))->toggleable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Date d\'inscription')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->striped()
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('conference')
                    ->relationship('conference', 'title'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(), // Action de vue prioritaire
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
            'index' => Pages\ListInscriptionConferences::route('/'),
            // Note: On retire les routes 'create' et 'edit' si on veut un mode consultation pure
            'view' => Pages\ViewInscriptionConference::route('/{record}'),
        ];
    }
}
