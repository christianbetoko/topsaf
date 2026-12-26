<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FormationResource\Pages;
use App\Models\Formation;
use App\Filament\Support\Fields;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FormationResource extends Resource
{
    protected static ?string $model = Formation::class;

    protected static ?string $modelLabel = 'formation';

    protected static ?string $pluralModelLabel = 'Formations';

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationGroup = 'Activités';
    protected static ?int $navigationSort = 1;
    
    protected static ?string $navigationLabel = 'Formations';

    public static function form(Form $form): Form
    {
        return $form->columns(3)->schema([
            Forms\Components\Group::make()->columnSpan(['lg' => 2])->schema([
                Forms\Components\Section::make('La formation')->icon('heroicon-o-academic-cap')->description('Tous les champs sont facultatifs : le site n’affiche que ceux que vous remplissez.')->columns(2)->schema([
                    Fields::title(Formation::untitled()),
                    Forms\Components\TextInput::make('code')->label('Code')->placeholder('Ex : FOR-2026-001')->maxLength(255),
                    Fields::rich('description', 'Description', 'formation'),
                ]),
                Forms\Components\Section::make('Organisation')->icon('heroicon-o-calendar-days')->columns(2)->schema([
                    Forms\Components\DatePicker::make('start_date')->label('Date de début')->live(onBlur: true),
                    Forms\Components\DatePicker::make('end_date')->label('Date de fin')->live(onBlur: true),
                    Forms\Components\TextInput::make('duration')->label('Durée')->placeholder('Ex : 3 jours')->maxLength(255)->live(onBlur: true),
                    Forms\Components\TextInput::make('location')->label('Lieu')->maxLength(255)->live(onBlur: true),
                    Forms\Components\TextInput::make('instructor')->label('Formateur')->maxLength(255)->live(onBlur: true),
                    Forms\Components\TextInput::make('price')->label('Prix')->placeholder('Ex : 50 USD')->maxLength(255)->live(onBlur: true),
                ]),
                Forms\Components\Section::make('Photos et vidéo')->icon('heroicon-o-photo')->schema([
                    Forms\Components\FileUpload::make('image')->label('Photo')->image()->imageEditor()->live(),
                    Fields::web('video_url', 'Lien vidéo (YouTube ou Vimeo)'),
                ]),
                Forms\Components\Section::make('Réglages')->icon('heroicon-o-cog-6-tooth')->columns(2)->schema([
                    Forms\Components\Toggle::make('is_active')->label('Ouverte aux inscriptions')->default(true)->inline(false),
                    Fields::slug(),
                ]),
            ]),
            Fields::previewColumn('formation'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('Aperçu'),
                Tables\Columns\TextColumn::make('title')
                    ->label('Formation')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('code')
                    ->label('Code')
                    ->badge()
                    ->color('gray'),
                Tables\Columns\TextColumn::make('price')
                    ->label('Prix'),
                Tables\Columns\TextColumn::make('start_date')
                    ->label('Début')
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Active'),
            ])
            ->striped()
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active'),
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
            'index' => Pages\ListFormations::route('/'),
            'create' => Pages\CreateFormation::route('/create'),
            'edit' => Pages\EditFormation::route('/{record}/edit'),
        ];
    }
}
