<?php

namespace App\Filament\Resources\InscriptionConferenceResource\Pages;

use App\Filament\Resources\InscriptionConferenceResource;
use App\Support\Exports;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInscriptionConferences extends ListRecords
{
    protected static string $resource = InscriptionConferenceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ...Exports::buttons('inscriptions-conferences'),
        ];
    }
}
