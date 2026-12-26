<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TemoignageResource\Pages;
use App\Filament\Support\Fields;
use App\Models\Temoignage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TemoignageResource extends Resource
{
    protected static ?string $model = Temoignage::class;

    protected static ?string $modelLabel = 'témoignage';

    protected static ?string $pluralModelLabel = 'Témoignages';

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-bottom-center-text';
    protected static ?string $navigationGroup = 'Contenus';
    protected static ?int $navigationSort = 1;
    
    protected static ?string $navigationLabel = 'Témoignages';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make('Identité & Contenu')
                            ->icon('heroicon-o-chat-bubble-left-right')
                            ->schema([
                                Forms\Components\TextInput::make('name')
                                    ->label('Nom complet')
                                    ->required(),

                                Forms\Components\TextInput::make('job')
                                    ->label('Profession / Titre'),

                                Forms\Components\TextInput::make('company')
                                    ->label('Entreprise'),

                                Forms\Components\Textarea::make('content')
                                    ->label('Le témoignage')
                                    ->rows(5)->autosize()
                                    ->columnSpanFull(),
                                    Fields::web('youtube_url', 'Lien YouTube'),
                            ])->columns(2),

                        Forms\Components\Section::make('Réseaux Sociaux & Liens')
                            ->icon('heroicon-o-share')
                            ->description('Liens vers les profils sociaux du témoin')
                            ->schema([
                                Fields::web('website', 'Site web', 'https://…'),
                                Fields::web('facebook', 'Facebook', 'https://…'),
                                Fields::web('linkedin', 'LinkedIn', 'https://…'),
                                Fields::web('twitter', 'X (Twitter)', 'https://…'),
                                Fields::web('instagram', 'Instagram', 'https://…'),
                                Fields::web('tiktok', 'TikTok', 'https://…'),
                                Fields::web('youtube', 'YouTube', 'https://…'),
                            ])->columns(2),
                    ])->columnSpan(['lg' => 2]),

                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make('Statut & Image')
                            ->icon('heroicon-o-photo')
                            ->schema([
                                Forms\Components\Toggle::make('is_active')
                                    ->label('Afficher en ligne')
                                    ->default(true),

                                Forms\Components\FileUpload::make('image')
                                    ->label('Photo de profil')
                                    ->image()
                                    
                                    ->imageEditor()
                                    
                                    ,
                            ]),
                    ])->columnSpan(['lg' => 1]),
            ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->circular(),

                Tables\Columns\TextColumn::make('name')
                    ->label('Nom')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('job')
                    ->label('Profession')
                    ->searchable(),

                Tables\Columns\TextColumn::make('company')
                    ->label('Entreprise')
                    ->toggleable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Actif')
                    ->boolean(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->striped()
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Statut Actif'),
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
            'index' => Pages\ListTemoignages::route('/'),
            'create' => Pages\CreateTemoignage::route('/create'),
            'edit' => Pages\EditTemoignage::route('/{record}/edit'),
        ];
    }
}
