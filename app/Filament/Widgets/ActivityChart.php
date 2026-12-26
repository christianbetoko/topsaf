<?php

namespace App\Filament\Widgets;

use App\Support\Figures;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Illuminate\Support\Str;

/** Base des graphiques du tableau de bord : couleurs du logo, axe à partir de zéro, nombres entiers. */
abstract class ActivityChart extends ChartWidget
{
    use InteractsWithPageFilters;

    protected const BLUE = '#2a6fdb';

    protected const GREEN = '#00a856';

    protected static ?string $pollingInterval = null;

    protected static ?string $maxHeight = '290px';

    protected function days(): int
    {
        return Figures::days($this->filters['periode'] ?? 30);
    }

    protected function options(bool $legend = false, bool $sideways = false, bool $stacked = false): array
    {
        $value = ['beginAtZero' => true, 'ticks' => ['precision' => 0], 'stacked' => $stacked, 'grid' => ['color' => 'rgba(128, 146, 176, .2)']];
        $label = ['stacked' => $stacked, 'grid' => ['display' => false], 'ticks' => ['autoSkip' => ! $sideways, 'maxRotation' => 0]];

        return [
            'indexAxis' => $sideways ? 'y' : 'x',
            'interaction' => $sideways ? ['mode' => 'nearest', 'axis' => 'y', 'intersect' => false] : ['mode' => 'index', 'intersect' => false],
            'plugins' => ['legend' => ['display' => $legend, 'position' => 'top', 'align' => 'start']],
            'scales' => $sideways ? ['x' => $value, 'y' => $label] : ['x' => $label, 'y' => $value],
        ];
    }

    protected function bars(iterable $rows, string $label): array
    {
        $rows = collect($rows);

        return [
            'labels' => $rows->keys()->map(fn (string $name) => Str::limit($name, 26))->all(),
            'datasets' => [['label' => $label, 'data' => $rows->values()->all(), 'backgroundColor' => self::BLUE, 'borderWidth' => 0, 'borderRadius' => 4, 'maxBarThickness' => 20]],
        ];
    }
}
