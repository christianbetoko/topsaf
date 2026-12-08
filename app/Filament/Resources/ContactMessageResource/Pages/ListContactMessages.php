<?php

namespace App\Filament\Resources\ContactMessageResource\Pages;

use App\Filament\Resources\ContactMessageResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListContactMessages extends ListRecords
{
    protected static string $resource = ContactMessageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
            Actions\Action::make('exportPdf')
                ->label('Exporter les messages en PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->color('primary')
                ->url(route('filament.admin.contact-messages.export-pdf')),
        ];
    }
}
