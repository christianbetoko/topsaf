<?php

namespace App\Filament\Resources\NewletterSubscriberResource\Pages;

use App\Filament\Resources\NewletterSubscriberResource;
use App\Support\Exports;
use Filament\Resources\Pages\ListRecords;

class ListNewletterSubscribers extends ListRecords
{
    protected static string $resource = NewletterSubscriberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ...Exports::buttons('abonnes'),
        ];
    }
}
