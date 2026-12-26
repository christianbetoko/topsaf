<?php

namespace App\Filament\Resources\EnterpriseResource\Pages;

use App\Filament\Resources\EnterpriseResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditEnterprise extends EditRecord
{
    protected static string $resource = EnterpriseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('open')->label('Voir sur le site')->icon('heroicon-o-arrow-top-right-on-square')->color('gray')->url(route('about'), true),
            Actions\DeleteAction::make(),
        ];
    }
}
