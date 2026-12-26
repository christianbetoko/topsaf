<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AlbumResource\Pages;
use App\Models\Album;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class AlbumResource extends Resource
{
    protected static ?string $model = Album::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';

    protected static ?string $navigationGroup = 'Contenus';

    protected static ?string $navigationLabel = 'Albums photos';

    protected static ?string $modelLabel = 'album';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Section::make('L’album')->columns(2)->schema([
                TextInput::make('title')->label('Titre')->required()->maxLength(150),
                DatePicker::make('taken_on')->label('Date des photos'),
                Textarea::make('description')->label('Description')->rows(2)->maxLength(500)->columnSpanFull(),
                Toggle::make('is_active')->label('Visible sur le site')->default(true),
            ]),
            Section::make('Les photos')
                ->description('Déposez plusieurs photos à la fois, puis faites-les glisser pour changer leur ordre. La première sert de couverture.')
                ->schema([
                    FileUpload::make('photos')->hiddenLabel()->required()
                        ->image()->multiple()->reorderable()->appendFiles()->panelLayout('grid')
                        ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                        ->maxFiles(80)->maxSize(8192)->disk('public')->directory('albums')
                        ->imageResizeMode('contain')->imageResizeTargetWidth('1920')->imageResizeTargetHeight('1920')->imageResizeUpscale(false),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                ImageColumn::make('photos')->label('Photos')->disk('public')->stacked()->limit(3)->limitedRemainingText(),
                TextColumn::make('title')->label('Titre')->searchable()->sortable()->wrap(),
                TextColumn::make('taken_on')->label('Date')->date('d/m/Y')->sortable()->placeholder('Non précisée'),
                ToggleColumn::make('is_active')->label('Visible'),
            ])
            ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAlbums::route('/'),
            'create' => Pages\CreateAlbum::route('/create'),
            'edit' => Pages\EditAlbum::route('/{record}/edit'),
        ];
    }
}
