<?php

namespace App\Filament\Widgets;

use App\Support\Figures;

class ActivitiesChart extends ActivityChart
{
    protected static ?string $heading = 'Inscrits par activité';

    protected static ?int $sort = 7;

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        return $this->bars(Figures::registrationsByActivity(), 'Inscrits');
    }

    protected function getOptions(): array
    {
        return $this->options(sideways: true);
    }
}
