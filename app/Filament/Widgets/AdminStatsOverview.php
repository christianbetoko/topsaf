<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\ContactMessageResource;
use App\Filament\Resources\InscriptionConferenceResource;
use App\Filament\Resources\InscriptionFormationResource;
use App\Filament\Resources\NewletterSubscriberResource;
use App\Models\SiteVisit;
use App\Support\Figures;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AdminStatsOverview extends StatsOverviewWidget
{
    use InteractsWithPageFilters;

    protected static ?int $sort = 1;

    protected static bool $isLazy = false;

    protected ?string $heading = 'Activité de la période';

    protected function getColumns(): int
    {
        return 3;
    }

    protected function getStats(): array
    {
        $days = Figures::days($this->filters['periode'] ?? 30);

        return [
            $this->stat('Pages vues', 'visites', $days),
            $this->stat('Messages reçus', 'messages', $days, ContactMessageResource::getUrl()),
            $this->stat('Inscriptions aux formations', 'formations', $days, InscriptionFormationResource::getUrl()),
            $this->stat('Inscriptions aux conférences', 'conferences', $days, InscriptionConferenceResource::getUrl()),
            $this->stat('Nouveaux abonnés', 'abonnes', $days, NewletterSubscriberResource::getUrl()),
            Stat::make('Pages vues depuis le début', $this->number((int) SiteVisit::sum('visits')))->description('Robots connus exclus')->icon('heroicon-o-eye'),
        ];
    }

    private function stat(string $label, string $what, int $days, ?string $url = null): Stat
    {
        [$now, $before] = Figures::compare($what, $days);
        $gap = $now - $before;

        return Stat::make($label, $this->number($now))
            ->description(match (true) {
                $gap > 0 => $this->number($gap).' de plus que la période précédente',
                $gap < 0 => $this->number(-$gap).' de moins que la période précédente',
                default => 'Autant que la période précédente',
            })
            ->descriptionIcon(match (true) {
                $gap > 0 => 'heroicon-m-arrow-trending-up',
                $gap < 0 => 'heroicon-m-arrow-trending-down',
                default => 'heroicon-m-minus',
            })
            ->descriptionColor($gap > 0 ? 'success' : 'gray')
            ->chart(Figures::series($what, $days)->values()->all())->chartColor('primary')
            ->url($url);
    }

    private function number(int $value): string
    {
        return number_format($value, 0, ',', ' ');
    }
}
