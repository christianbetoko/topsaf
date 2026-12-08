<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\ConferenceResource;
use App\Filament\Resources\ContactMessageResource;
use App\Filament\Resources\EventResource;
use App\Filament\Resources\FormationResource;
use App\Filament\Resources\ProductResource;
use App\Models\Conference;
use App\Models\ContactMessage;
use App\Models\Event;
use App\Models\Formation;
use App\Models\InscriptionConference;
use App\Models\InscriptionFormation;
use App\Models\Product;
use App\Models\SiteVisit;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AdminStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = -4;

    protected ?string $heading = 'Vue d’ensemble';

    protected ?string $description = 'Suivez le trafic du site, les contenus publiés et les demandes reçues.';

    protected function getStats(): array
    {
        $today = now()->startOfDay();
        $dailyVisits = SiteVisit::query()
            ->whereBetween('visit_date', [
                $today->copy()->subDays(29)->toDateString(),
                $today->toDateString(),
            ])
            ->pluck('visits', 'visit_date');

        $visitsLast30DaysByDay = collect(range(29, 0))
            ->map(fn (int $daysAgo): float => (float) (
                $dailyVisits->get($today->copy()->subDays($daysAgo)->toDateString()) ?? 0
            ))
            ->all();

        return [
            Stat::make('Visites totales', SiteVisit::query()->sum('visits'))
                ->description('Pages publiques vues depuis l’activation (non uniques)')
                ->descriptionIcon('heroicon-o-eye')
                ->color('primary'),
            Stat::make('Visites (30 derniers jours)', array_sum($visitsLast30DaysByDay))
                ->description('Pages publiques consultées, robots connus exclus')
                ->descriptionIcon('heroicon-o-chart-bar')
                ->chart($visitsLast30DaysByDay)
                ->color('info'),
            Stat::make('Produits actifs', Product::query()->where('is_active', true)->count())
                ->description('Produits visibles dans le catalogue')
                ->descriptionIcon('heroicon-o-shopping-bag')
                ->color('primary')
                ->url(ProductResource::getUrl('index')),
            Stat::make('Formations actives', Formation::query()->where('is_active', true)->count())
                ->description('Formations publiées sur le site')
                ->descriptionIcon('heroicon-o-academic-cap')
                ->color('success')
                ->url(FormationResource::getUrl('index')),
            Stat::make('Conférences actives', Conference::query()->where('is_active', true)->count())
                ->description('Conférences publiées sur le site')
                ->descriptionIcon('heroicon-o-presentation-chart-bar')
                ->color('info')
                ->url(ConferenceResource::getUrl('index')),
            Stat::make('Événements actifs', Event::query()->where('is_active', true)->count())
                ->description('Événements publiés sur le site')
                ->descriptionIcon('heroicon-o-calendar-days')
                ->color('success')
                ->url(EventResource::getUrl('index')),
            Stat::make(
                'Inscriptions reçues',
                InscriptionFormation::query()->count() + InscriptionConference::query()->count(),
            )
                ->description('Formations et conférences')
                ->descriptionIcon('heroicon-o-user-group')
                ->color('warning'),
            Stat::make('Messages reçus', ContactMessage::query()->count())
                ->description('Demandes envoyées par le formulaire')
                ->descriptionIcon('heroicon-o-envelope')
                ->color('primary')
                ->url(ContactMessageResource::getUrl('index')),
        ];
    }
}
