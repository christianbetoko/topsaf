<?php

namespace App\Filament\Widgets;

use App\Support\Figures;

class CitiesChart extends ActivityChart
{
    protected static ?string $heading = 'Villes avec le plus d’adresses';

    protected static ?int $sort = 6;

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        return $this->bars(Figures::addressesByCity(), 'Adresses');
    }

    protected function getOptions(): array
    {
        return $this->options(sideways: true);
    }
}
