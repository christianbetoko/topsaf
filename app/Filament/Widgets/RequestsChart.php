<?php

namespace App\Filament\Widgets;

use App\Support\Figures;

class RequestsChart extends ActivityChart
{
    protected static ?string $heading = 'Messages et inscriptions';

    protected static ?int $sort = 3;

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $messages = Figures::series('messages', $this->days());
        $conferences = Figures::series('conferences', $this->days());
        $registrations = Figures::series('formations', $this->days())->map(fn (int $count, string $day) => $count + $conferences[$day]);
        $bar = fn (string $label, $rows, string $color) => ['label' => $label, 'data' => $rows->values()->all(), 'backgroundColor' => $color, 'borderWidth' => 0, 'borderRadius' => 4, 'maxBarThickness' => 22];

        return [
            'labels' => $messages->keys()->all(),
            'datasets' => [$bar('Messages', $messages, self::BLUE), $bar('Inscriptions', $registrations, self::GREEN)],
        ];
    }

    protected function getOptions(): array
    {
        return $this->options(legend: true, stacked: true);
    }
}
