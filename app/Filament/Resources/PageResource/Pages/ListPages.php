<?php

namespace App\Filament\Resources\PageResource\Pages;

use App\Filament\Resources\PageResource;
use App\Models\Page;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPages extends ListRecords
{
    protected static string $resource = PageResource::class;

    protected ?string $subheading = 'Modifiez les textes et les photos de chaque page, ajoutez des sections ou créez une nouvelle page.';

    public function mount(): void
    {
        // Une page ajoutée au code apparaît ici sans autre manipulation
        Page::sync();
        parent::mount();
    }

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->label('Créer une page')];
    }
}
