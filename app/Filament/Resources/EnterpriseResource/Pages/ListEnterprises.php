<?php

namespace App\Filament\Resources\EnterpriseResource\Pages;

use App\Filament\Resources\EnterpriseResource;
use App\Models\Enterprise;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListEnterprises extends ListRecords
{
    protected static string $resource = EnterpriseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->visible(fn () => Enterprise::current() === null),
        ];
    }

    /** Une seule fiche est affichée sur le site : on l'ouvre directement. */
    public function mount(): void
    {
        parent::mount();
        if (Enterprise::count() === 1) {
            $this->redirect(EnterpriseResource::getUrl('edit', ['record' => Enterprise::current()]));
        }
    }
}
