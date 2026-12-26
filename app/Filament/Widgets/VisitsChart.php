<?php

namespace App\Filament\Widgets;

use App\Support\Figures;

class VisitsChart extends ActivityChart
{
    protected static ?string $heading = 'Pages vues';

    protected static ?int $sort = 2;

    protected function getType(): string
    {
        return 'line';
    }

    protected function getData(): array
    {
        $visits = Figures::series('visites', $this->days());

        return [
            'labels' => $visits->keys()->all(),
            'datasets' => [['label' => 'Pages vues', 'data' => $visits->values()->all(), 'borderColor' => self::BLUE, 'backgroundColor' => 'rgba(42, 111, 219, .12)', 'fill' => true, 'borderWidth' => 2, 'pointRadius' => 0, 'pointHoverRadius' => 5, 'pointHitRadius' => 14, 'tension' => .25]],
        ];
    }

    protected function getOptions(): array
    {
        return $this->options();
    }
}
