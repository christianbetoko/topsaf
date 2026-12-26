<?php

namespace App\Http\Controllers\Filament;

use App\Support\Exports;
use App\Support\Figures;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

/** Téléchargements PDF de l'administration (route réservée aux personnes connectées). */
class ExportPdfController
{
    public function __invoke(Request $request, string $type): Response
    {
        $export = Exports::all()[$type] ?? abort(404);
        $dates = $export['dated'] ? Validator::make($request->only('du', 'au'), ['du' => 'nullable|date_format:Y-m-d', 'au' => 'nullable|date_format:Y-m-d'])->valid() : [];
        $rows = $export['query']
            ->when($dates['du'] ?? null, fn ($query, $date) => $query->whereDate('created_at', '>=', $date))
            ->when($dates['au'] ?? null, fn ($query, $date) => $query->whereDate('created_at', '<=', $date))
            ->get();
        $period = collect(['du' => $dates['du'] ?? null, 'au' => $dates['au'] ?? null])->filter()->map(fn ($date, $word) => $word.' '.date('d/m/Y', strtotime($date)))->implode(' ');

        return self::pdf($type === 'messages' ? 'filament.exports.contact-messages' : 'filament.exports.table', [
            'title' => $export['title'], 'period' => $period, 'rows' => $rows, 'messages' => $rows, 'columns' => $export['columns'],
        ], ($type === 'messages' ? 'messages-contact' : $type).'-'.now()->format('Y-m-d'), $export['wide']);
    }

    /** Rapport d'activité : les chiffres du tableau de bord. */
    public function report(Request $request): Response
    {
        $days = Figures::days($request->query('periode'));

        return self::pdf('filament.exports.report', ['title' => 'Rapport d’activité', 'period' => Figures::PERIODS[$days], 'days' => $days], 'rapport-activite-'.now()->format('Y-m-d'));
    }

    public static function pdf(string $view, array $data, string $name, bool $wide = false): Response
    {
        set_time_limit(120);

        return Pdf::loadView($view, ['generatedAt' => now(), ...$data])->setPaper('a4', $wide ? 'landscape' : 'portrait')->setOption('isFontSubsettingEnabled', true)->download($name.'.pdf');
    }
}
