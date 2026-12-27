<?php

namespace App\Filament\Resources\ArticleResource\Pages;

use App\Filament\Resources\ArticleResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditArticle extends EditRecord
{
    protected static string $resource = ArticleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('open')->label('Voir sur le site')->icon('heroicon-o-arrow-top-right-on-square')->color('gray')
                ->url(fn () => route('actualite', $this->getRecord()->slug), true)->visible(fn () => $this->getRecord()->is_active && ! $this->getRecord()->isScheduled()),
            Actions\DeleteAction::make(),
        ];
    }
}
