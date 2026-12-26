<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\ContactMessageResource;
use App\Models\ContactMessage;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestMessages extends TableWidget
{
    protected static ?string $heading = 'Derniers messages';

    protected static ?int $sort = 9;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table->query(ContactMessage::query()->latest()->limit(6))->paginated(false)
            ->emptyStateHeading('Aucun message reçu')
            ->recordUrl(fn () => ContactMessageResource::getUrl())
            ->columns([
                TextColumn::make('name')->label('Nom')->limit(40),
                TextColumn::make('subject')->label('Objet')->limit(50),
                TextColumn::make('message')->label('Message')->limit(70)->color('gray'),
                TextColumn::make('created_at')->label('Reçu le')->dateTime('d/m/Y H:i'),
            ]);
    }
}
