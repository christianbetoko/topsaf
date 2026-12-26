<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EnterpriseResource\Pages;
use App\Models\Enterprise;
use App\Filament\Support\Fields;
use Filament\Forms\Components\Group;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;

class EnterpriseResource extends Resource
{
    protected static ?string $model = Enterprise::class;

    protected static ?string $modelLabel = 'entreprise';

    protected static ?string $pluralModelLabel = 'Entreprise';

    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';
    protected static ?string $navigationGroup = 'Site & identité';
    protected static ?int $navigationSort = 1;
    
    protected static ?string $navigationLabel = 'Entreprise';

    public static function form(Form $form): Form
    {
        $text = fn (string $name, string $label, string $where, int $rows = 3) => Textarea::make($name)->label($label)->rows($rows)->autosize()->maxLength(5000)->live(onBlur: true)->helperText($where);

        return $form->columns(3)->schema([
            Group::make()->columnSpan(['lg' => 2])->schema([
                Section::make('Identité')->icon('heroicon-o-building-office-2')->schema([
                    TextInput::make('name')->label('Nom de l’entreprise')->maxLength(255)->live(onBlur: true)->helperText('Affiché dans « Qui sommes-nous ».'),
                    $text('slogan', 'Slogan', 'Affiché dans « Qui sommes-nous » et en bas de toutes les pages.', 2),
                    $text('about', 'En bref', 'Affiché dans « Qui sommes-nous », sous le nom.'),
                ]),
                Section::make('Mission et vision')->icon('heroicon-o-light-bulb')->schema([
                    $text('mission', 'Notre mission', 'Affichée à l’accueil et dans « Qui sommes-nous ».'),
                    $text('vision', 'Notre vision', 'Affichée à l’accueil et dans « Qui sommes-nous ».'),
                ]),
                Section::make('Présentation et histoire')->icon('heroicon-o-document-text')->schema([
                    Fields::rich('description', 'Présentation complète')->helperText('Affichée dans « Qui sommes-nous ».'),
                    Fields::rich('historique', 'Histoire de l’entreprise')->helperText('Affichée dans « Notre histoire ».'),
                ]),
                Section::make('Logos')->icon('heroicon-o-photo')->columns(3)->schema([
                    FileUpload::make('logo')->label('Logo principal')->image(),
                    FileUpload::make('logo_sans_fond')->label('Logo sans fond')->image(),
                    FileUpload::make('logo2')->label('Logo du partenaire')->image(),
                ]),
            ]),
            Fields::previewColumn('enterprise'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('logo')
                    ->label('Logo')
                    ->circular(),
                
                TextColumn::make('name')
                    ->label('Nom')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('slogan')
                    ->label('Slogan')
                    ->limit(30)
                    ->toggleable(),

                TextColumn::make('mission')
                    ->label('Mission')
                    ->limit(20)
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->label('Date de création')
                    ->dateTime('d/m/Y')
                    ->sortable(),
            ])
            ->striped()
            ->defaultSort('created_at', 'desc')
            ->filters([])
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
            'index' => Pages\ListEnterprises::route('/'),
            'create' => Pages\CreateEnterprise::route('/create'),
            'edit' => Pages\EditEnterprise::route('/{record}/edit'),
        ];
    }
}
