<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\InscriptionFormationResource;
use App\Models\InscriptionFormation;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestRegistrations extends TableWidget
{
    protected static ?string $heading = 'Dernières inscriptions aux formations';

    protected static ?int $sort = 8;

    public function table(Table $table): Table
    {
        return $table->query(InscriptionFormation::query()->with('formation')->latest()->limit(6))->paginated(false)
            ->emptyStateHeading('Aucune inscription')
            ->recordUrl(fn () => InscriptionFormationResource::getUrl())
            ->columns([
                TextColumn::make('nom')->label('Nom')->formatStateUsing(fn ($record) => trim($record->prenom.' '.$record->nom)),
                TextColumn::make('formation.title')->label('Formation')->limit(40),
                TextColumn::make('created_at')->label('Date')->date('d/m/Y'),
            ]);
    }
}
