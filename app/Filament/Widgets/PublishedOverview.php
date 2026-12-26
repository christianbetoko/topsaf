<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\AddressResource;
use App\Filament\Resources\AlbumResource;
use App\Filament\Resources\ConferenceResource;
use App\Filament\Resources\EventResource;
use App\Filament\Resources\FormationResource;
use App\Filament\Resources\ProductResource;
use App\Filament\Resources\TemoignageResource;
use App\Support\Figures;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PublishedOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 4;

    protected static ?string $pollingInterval = null;

    protected ?string $heading = 'En ligne aujourd’hui';

    protected function getColumns(): int
    {
        return 4;
    }

    protected function getStats(): array
    {
        $links = [
            'Produits' => [ProductResource::class, 'heroicon-o-shopping-bag'],
            'Produits en rupture' => [ProductResource::class, 'heroicon-o-exclamation-triangle'],
            'Formations' => [FormationResource::class, 'heroicon-o-academic-cap'],
            'Conférences' => [ConferenceResource::class, 'heroicon-o-microphone'],
            'Événements' => [EventResource::class, 'heroicon-o-calendar-days'],
            'Témoignages' => [TemoignageResource::class, 'heroicon-o-chat-bubble-left-right'],
            'Adresses' => [AddressResource::class, 'heroicon-o-map-pin'],
            'Albums photos' => [AlbumResource::class, 'heroicon-o-photo'],
        ];

        return collect(Figures::published())
            ->map(fn (int $count, string $label) => Stat::make($label, $count)->icon($links[$label][1])->url($links[$label][0]::getUrl()))
            ->values()->all();
    }
}
