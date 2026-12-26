<?php
namespace App\Filament\Resources;

use App\Filament\Resources\AddressResource\Pages;
use App\Models\Address;
use App\Filament\Support\Fields;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AddressResource extends Resource
{
    protected static ?string $model = Address::class;

    protected static ?string $modelLabel = 'adresse';

    protected static ?string $pluralModelLabel = 'Adresses et points de vente';

    protected static ?string $navigationIcon = 'heroicon-o-map-pin';
    protected static ?string $navigationGroup = 'Contacts & adresses';
    protected static ?int $navigationSort = 2;
    protected static ?string $navigationLabel = 'Adresses & Points de vente';

    public static function form(Form $form): Form
    {
        return $form->columns(3)->schema([
            Forms\Components\Group::make()->columnSpan(['lg' => 2])->schema([
                Forms\Components\Section::make('Le lieu')->icon('heroicon-o-map-pin')->columns(2)->schema([
                    Forms\Components\TextInput::make('name')->label('Nom du lieu')->required()->placeholder('Ex : Siège social, Extension Gombe')->maxLength(255),
                    Forms\Components\TextInput::make('city')->label('Ville')->placeholder('Ex : Kinshasa')->maxLength(255),
                    Forms\Components\Textarea::make('address')->label('Adresse')->placeholder('Numéro, avenue, quartier, commune, point de repère')->rows(3)->autosize()->maxLength(2000)->columnSpanFull(),
                    Forms\Components\TextInput::make('country')->label('Pays')->default('RDC')->maxLength(255),
                ]),
                Forms\Components\Section::make('Contact de cette adresse')->icon('heroicon-o-chat-bubble-left-right')->columns(2)
                    ->description('Propre à ce lieu. Les contacts généraux se règlent dans « Contacts de l’entreprise ».')
                    ->schema([
                        Forms\Components\TextInput::make('contact_name')->label('Personne à contacter')->placeholder('Ex : Mme Esther')->maxLength(255),
                        Fields::whatsapp()->helperText('Affiche un bouton WhatsApp à côté de l’adresse.'),
                        Forms\Components\TextInput::make('phone')->label('Autre numéro (appels)')->tel()->maxLength(255),
                        Forms\Components\TextInput::make('email')->label('Adresse e-mail')->email()->maxLength(255),
                    ]),
                Forms\Components\Section::make('Coordonnées GPS')->icon('heroicon-o-globe-alt')->columns(2)->collapsed()
                    ->description('Facultatif. Sans GPS, l’itinéraire utilise l’adresse écrite.')
                    ->schema([
                        Forms\Components\TextInput::make('latitude')->label('Latitude')->maxLength(255),
                        Forms\Components\TextInput::make('longitude')->label('Longitude')->maxLength(255),
                    ]),
            ]),
            Forms\Components\Group::make()->columnSpan(['lg' => 1])->schema([
                Forms\Components\Section::make('Statut et photo')->icon('heroicon-o-photo')->schema([
                    Forms\Components\Toggle::make('is_active')->label('Adresse active')->default(true)->helperText('Vous pouvez activer autant d’adresses que vous voulez.'),
                    Forms\Components\FileUpload::make('image')->label('Photo du lieu')->image()->imageEditor(),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('Photo'),

                Tables\Columns\TextColumn::make('name')
                    ->label('Nom')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('city')
                    ->label('Ville')
                    ->searchable(),

                Tables\Columns\TextColumn::make('address')
                    ->label('Adresse')
                    ->limit(30),

                Tables\Columns\TextColumn::make('whatsapp')->label('WhatsApp')->placeholder('Non indiqué')->copyable()->toggleable(),

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Active'),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->striped()
            ->paginated([25, 50, 100, 'all'])
            ->defaultPaginationPageOption(50)
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Statut actif'),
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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAddresses::route('/'),
            'create' => Pages\CreateAddress::route('/create'),
            'edit' => Pages\EditAddress::route('/{record}/edit'),
        ];
    }
}
