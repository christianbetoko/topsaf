<?php

namespace App\Filament\Pages;

use App\Support\Exports;
use App\Support\Figures;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Pages\Dashboard\Concerns\HasFiltersForm;

class Dashboard extends BaseDashboard
{
    use HasFiltersForm;

    protected static ?string $title = 'Tableau de bord';

    public function filtersForm(Form $form): Form
    {
        return $form->schema([
            Select::make('periode')->label('Période')->options(Figures::PERIODS)->default(30)->selectablePlaceholder(false),
        ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('report')->label('Rapport PDF')->icon('heroicon-o-document-chart-bar')
                ->action(fn () => $this->redirect(route('filament.admin.report', ['periode' => Figures::days($this->filters['periode'] ?? 30)]))),
            ActionGroup::make(array_map(
                fn (string $type, array $export) => Action::make('excel-'.$type)->label($export['title'])->icon('heroicon-o-table-cells')->url(route('filament.admin.export-excel', $type)),
                array_keys(Exports::all()),
                Exports::all(),
            ))->label('Données en Excel')->icon('heroicon-o-table-cells')->color('success')->button(),
            ActionGroup::make(array_map(
                fn (string $type, array $export) => Action::make($type)->label($export['title'])->icon('heroicon-o-document-arrow-down')->url(route('filament.admin.export', $type)),
                array_keys(Exports::all()),
                Exports::all(),
            ))->label('Données en PDF')->icon('heroicon-o-arrow-down-tray')->color('gray')->button(),
        ];
    }
}
