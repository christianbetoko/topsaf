<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NewletterSubscriberResource\Pages;
use App\Models\NewletterSubscriber;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

/** Les abonnés s'inscrivent depuis le site ; ici, on les consulte et on les retire. */
class NewletterSubscriberResource extends Resource
{
    protected static ?string $model = NewletterSubscriber::class;

    protected static ?string $slug = 'newsletter-abonnes';

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationGroup = 'Contacts & adresses';

    protected static ?string $navigationLabel = 'Abonnés newsletter';

    protected static ?string $modelLabel = 'abonné';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->whereNotNull('email');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('email')->label('Adresse e-mail')->searchable()->sortable()->copyable(),
                TextColumn::make('created_at')->label('Inscrit le')->dateTime('d/m/Y H:i')->sortable(),
            ])
            ->actions([Tables\Actions\DeleteAction::make()])
            ->bulkActions([Tables\Actions\DeleteBulkAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListNewletterSubscribers::route('/')];
    }
}
