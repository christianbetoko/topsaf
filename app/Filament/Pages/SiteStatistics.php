<?php

namespace App\Filament\Pages;

use App\Support\Figures;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Livewire\Attributes\Url;

/** Vraies statistiques : tout est compté par le site, rien n'est saisi à la main. */
class SiteStatistics extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-presentation-chart-line';

    protected static ?string $navigationLabel = 'Statistiques réelles du site';

    protected static ?string $title = 'Statistiques réelles du site';

    protected static ?string $slug = 'statistiques-du-site';

    protected static ?int $navigationSort = -1;

    protected static string $view = 'filament.pages.site-statistics';

    protected ?string $subheading = 'Comptées automatiquement. Les robots connus et l’équipe connectée à l’administration ne sont pas comptés.';

    #[Url]
    public $periode = 30;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('report')->label('Rapport PDF')->icon('heroicon-o-document-chart-bar')->color('gray')
                ->action(fn () => $this->redirect(route('filament.admin.report', ['periode' => Figures::days($this->periode)]))),
        ];
    }

    protected function getViewData(): array
    {
        $days = Figures::days($this->periode);

        return [
            'days' => $days,
            'cards' => collect(Figures::MEASURED)->map(fn (string $label, string $what) => ['label' => $label, 'period' => Figures::compare($what, $days), 'total' => Figures::total($what)]),
            'pages' => Figures::topPages($days),
            'activities' => Figures::registrationsByActivity(),
            'daily' => Figures::series('visites', $days),
        ];
    }
}
