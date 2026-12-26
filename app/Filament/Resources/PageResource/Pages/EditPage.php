<?php

namespace App\Filament\Resources\PageResource\Pages;

use App\Filament\Resources\PageResource;
use App\Support\PageCatalog;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPage extends EditRecord
{
    protected static string $resource = PageResource::class;

    protected ?string $subheading = 'Un champ vidé fait disparaître la partie concernée. {adresses}, {annee} et {email} sont remplacés par le nombre d’adresses, l’année et l’e-mail du site.';

    public function getTitle(): string
    {
        return 'Modifier « '.$this->getRecord()->title.' »';
    }

    /** Montre les textes d'origine pour tout ce qui n'a pas encore été modifié. */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        if ($page = PageCatalog::all()[$data['key'] ?? ''] ?? null) {
            $photos = [];
            foreach ($page['fields'] as $fields) {
                $photos += array_filter($fields, fn ($field) => $field[0] === 'image');
            }
            $data['content'] = ($data['content'] ?? []) + array_fill_keys(array_keys($photos), null) + $page['content'] + ['explore' => $page['explore'] ?? []];
        }

        return $data;
    }

    /** N'enregistre que ce qui diffère du texte d'origine : le reste suit les mises à jour du site. */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        $page = PageCatalog::all()[$this->getRecord()->key ?? ''] ?? null;
        if ($page && isset($data['content'])) {
            $start = $page['content'] + ['explore' => $page['explore'] ?? []];
            $data['content'] = array_filter($data['content'], fn ($value, $name) => ! self::same($value, $start[$name] ?? null), ARRAY_FILTER_USE_BOTH);
        }

        return $data;
    }

    private static function same(mixed $value, mixed $start): bool
    {
        return json_encode(self::tidy($value)) === json_encode(self::tidy($start));
    }

    private static function tidy(mixed $value): mixed
    {
        if (! is_array($value)) {
            return $value === '' ? null : $value;
        }
        $value = array_filter(array_map(self::tidy(...), $value), fn ($item) => $item !== null);
        if (! array_is_list($value)) {
            ksort($value);
        }

        return $value;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('phone')->label('Aperçu téléphone')->icon('heroicon-o-device-phone-mobile')->color('gray')
                ->modalHeading('Aperçu sur téléphone')->modalDescription('La page telle qu’elle est enregistrée. Faites défiler l’écran.')->modalWidth('md')->modalSubmitAction(false)->modalCancelActionLabel('Fermer')
                ->modalContent(fn () => view('filament.phone', ['url' => $this->getRecord()->url()]))
                ->visible(fn () => $this->getRecord()->url() !== null && $this->getRecord()->is_active),
            Action::make('open')->label('Voir la page')->icon('heroicon-o-arrow-top-right-on-square')->color('gray')->url(fn () => $this->getRecord()->url(), true)->visible(fn () => $this->getRecord()->url() !== null && $this->getRecord()->is_active),
            DeleteAction::make()->visible(fn () => $this->getRecord()->key === null),
        ];
    }

    protected function getRedirectUrl(): ?string
    {
        return null;
    }
}
