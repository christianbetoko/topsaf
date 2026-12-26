<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NewsletterResource\Pages;
use App\Models\Newsletter;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class NewsletterResource extends Resource
{
    protected static ?string $model = Newsletter::class;

    protected static ?string $navigationIcon = 'heroicon-o-paper-airplane';

    protected static ?string $navigationGroup = 'Contacts & adresses';

    protected static ?string $navigationLabel = 'Newsletter';

    protected static ?string $modelLabel = 'lettre';

    protected static ?string $pluralModelLabel = 'Newsletter';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Section::make('La lettre')
                ->description('Enregistrez, envoyez-vous un essai, puis cliquez sur « Envoyer aux abonnés ». Le lien de désinscription est ajouté automatiquement.')
                ->schema([
                    TextInput::make('subject')->label('Objet')->required()->maxLength(150),
                    FileUpload::make('image')->label('Photo en haut de la lettre')->image()->directory('newsletter')->maxSize(3072),
                    RichEditor::make('body')->label('Texte')->required()
                        ->toolbarButtons(['bold', 'italic', 'link', 'h2', 'h3', 'bulletList', 'orderedList', 'undo', 'redo']),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('subject')->label('Objet')->searchable()->wrap(),
                TextColumn::make('sent_at')->label('Envoyée le')->dateTime('d/m/Y H:i')->placeholder('Brouillon')->sortable(),
                TextColumn::make('delivered')->label('Destinataires')->state(fn (Newsletter $record) => $record->deliveredCount()),
                TextColumn::make('created_at')->label('Créée le')->dateTime('d/m/Y')->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->actions([Tables\Actions\EditAction::make()->label('Ouvrir'), Tables\Actions\DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListNewsletters::route('/'),
            'create' => Pages\CreateNewsletter::route('/create'),
            'edit' => Pages\EditNewsletter::route('/{record}/edit'),
        ];
    }
}
