<?php

namespace App\Filament\Widgets;

use App\Support\Figures;

class CategoriesChart extends ActivityChart
{
    protected static ?string $heading = 'Produits par catégorie';

    protected static ?int $sort = 5;

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        return $this->bars(Figures::productsByCategory(), 'Produits');
    }

    protected function getOptions(): array
    {
        return $this->options(sideways: true);
    }
}
