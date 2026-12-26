<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContactInfoResource\Pages;
use App\Models\ContactInfo;
use App\Support\WhatsApp;
use App\Filament\Support\Fields;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Section;
use Filament\Tables\Columns\TextColumn;

class ContactInfoResource extends Resource
{
    protected static ?string $model = ContactInfo::class;

    protected static ?string $modelLabel = 'contact';

    protected static ?string $pluralModelLabel = 'Contacts de l’entreprise';

    // Icône qui apparaîtra dans le menu latéral
    protected static ?string $navigationIcon = 'heroicon-o-identification';
    protected static ?string $navigationGroup = 'Contacts & adresses';
    protected static ?int $navigationSort = 1;
    
    // Libellé dans le menu
    protected static ?string $navigationLabel = 'Contacts de l’entreprise';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Section::make('Contact')->icon('heroicon-o-identification')->columns(2)
                ->description('Coordonnées de l’entreprise. Le contact propre à un lieu se règle dans « Adresses et points de vente ».')
                ->schema([
                    TextInput::make('name')->label('Nom du contact')->placeholder('Ex : Service client, Direction')->maxLength(255),
                    Fields::whatsapp()->helperText('Tous les boutons WhatsApp du site utilisent le contact général.'),
                    TextInput::make('phone')->label('Autre numéro (appels)')->tel()->placeholder('+243 …')->maxLength(255),
                    TextInput::make('email')->label('Adresse e-mail')->email()->maxLength(255),
                    Textarea::make('address')->label('Adresse')->rows(3)->autosize()->maxLength(2000)->columnSpanFull(),
                    Toggle::make('is_general')->label('Contact général de l’entreprise')->default(true)->helperText('Affiché en haut du site, en bas et dans « Nous contacter ». Sinon, il est rangé avec les contacts des adresses.'),
                    Toggle::make('is_active')->label('Visible sur le site')->default(true),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nom')->placeholder('Sans nom')->searchable(),

                TextColumn::make('whatsapp')->label('WhatsApp')->state(fn (ContactInfo $record) => WhatsApp::pretty($record->whatsappNumber()))->placeholder('Aucun')->copyable(),

                Tables\Columns\ToggleColumn::make('is_general')->label('Général'),

                Tables\Columns\ToggleColumn::make('is_active')->label('Visible'),

                TextColumn::make('address')
                    ->label('Adresse')
                    ->searchable()
                    ->limit(50),

                TextColumn::make('phone')
                    ->label('Téléphone')
                    ->copyable() // Permet de copier d'un clic
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('email')
                    ->label('Email')
                    ->icon('heroicon-m-envelope')
                    ->searchable(),

                TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->striped()
            ->defaultSort('created_at', 'desc')
            ->filters([
                // Ajoute des filtres ici si nécessaire
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('activer')->label('Activer')->icon('heroicon-o-check-circle')->color('success')->deselectRecordsAfterCompletion()
                        ->action(fn ($records) => $records->each->update(['is_active' => true])),
                    Tables\Actions\BulkAction::make('desactiver')->label('Désactiver')->icon('heroicon-o-x-circle')->color('gray')->deselectRecordsAfterCompletion()
                        ->action(fn ($records) => $records->each->update(['is_active' => false])),
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListContactInfos::route('/'),
            'create' => Pages\CreateContactInfo::route('/create'),
            'edit' => Pages\EditContactInfo::route('/{record}/edit'),
        ];
    }
}
