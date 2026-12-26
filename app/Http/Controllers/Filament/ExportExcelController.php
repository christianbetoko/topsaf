<?php

namespace App\Http\Controllers\Filament;

use App\Support\Exports;
use Illuminate\Http\Request;
use OpenSpout\Common\Entity\Cell\NumericCell;
use OpenSpout\Common\Entity\Cell\StringCell;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Writer\XLSX\Options;
use OpenSpout\Writer\XLSX\Writer;
use Symfony\Component\HttpFoundation\Response;

/** Téléchargements Excel de l'administration (route réservée aux personnes connectées). */
class ExportExcelController
{
    public function __invoke(Request $request, string $type): Response
    {
        $export = Exports::all()[$type] ?? abort(404);
        [$rows] = Exports::rows($export, $request);

        $options = new Options;
        foreach (array_values($export['columns']) as $i => $value) {
            $options->setColumnWidth(array_keys($export['columns'])[$i] === 'Message' ? 70 : 24, $i + 1);
        }
        $path = tempnam(sys_get_temp_dir(), 'topsaf');
        $writer = new Writer($options);
        $writer->openToFile($path);
        $writer->addRow(Row::fromValues(array_keys($export['columns']), (new Style)->setFontBold()->setFontColor('FFFFFF')->setBackgroundColor('0348AD')));
        $wrap = (new Style)->setShouldWrapText();
        foreach ($rows as $row) {
            // Toujours du texte : une cellule commençant par « = » ne doit jamais devenir une formule
            $writer->addRow(new Row(array_values(array_map(function (\Closure $value) use ($row, $wrap) {
                $value = $value($row);

                return is_int($value) || is_float($value) ? new NumericCell($value, null) : new StringCell(mb_substr((string) $value, 0, 32000), $wrap);
            }, $export['columns']))));
        }
        $writer->close();

        return response()->download($path, ($type === 'messages' ? 'personnes-contact' : $type).'-'.now()->format('Y-m-d').'.xlsx', ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'])->deleteFileAfterSend();
    }
}
