<?php

namespace App\Filament\Resources\NewsletterResource\Pages;

use App\Filament\Resources\NewsletterResource;
use App\Support\Emails;
use Filament\Actions;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditNewsletter extends EditRecord
{
    protected static string $resource = NewsletterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('test')
                ->label('Envoyer un essai')
                ->icon('heroicon-m-beaker')
                ->color('gray')
                ->form([TextInput::make('email')->label('Adresse e-mail')->email()->required()->default(fn () => auth()->user()?->email)])
                ->action(function (array $data) {
                    $this->save(shouldRedirect: false, shouldSendSavedNotification: false);
                    Emails::send($data['email'], Emails::letter($this->record))
                        ? Notification::make()->title('Essai envoyé à '.$data['email'])->success()->send()
                        : Notification::make()->title('Essai non envoyé')->body('Le serveur d\'e-mail a refusé l\'envoi. Le détail figure dans le journal du site.')->danger()->persistent()->send();
                }),

            Actions\Action::make('send')
                ->label(fn () => $this->record->sent_at ? 'Reprendre l\'envoi' : 'Envoyer aux abonnés')
                ->icon('heroicon-m-paper-airplane')
                ->visible(fn () => ! $this->record->sent_at || $this->record->remaining()->exists())
                ->requiresConfirmation()
                ->modalHeading('Envoyer cette lettre ?')
                ->modalDescription(fn () => 'Elle part tout de suite à '.$this->record->remaining()->count().' abonné(s). Un envoi ne peut pas être annulé.')
                ->modalSubmitActionLabel('Envoyer')
                ->action(function () {
                    $this->save(shouldRedirect: false, shouldSendSavedNotification: false);
                    $result = Emails::deliver($this->record);
                    $note = Notification::make()->title($result['sent'].' e-mail(s) envoyé(s)');
                    if ($result['left'] > 0) {
                        $note->body($result['left'].' abonné(s) n\'ont pas encore reçu la lettre'.($result['failed'] ? ' ('.$result['failed'].' refus du serveur)' : '').'. Cliquez sur « Reprendre l\'envoi ».')->warning()->persistent();
                    } else {
                        $note->success();
                    }
                    $note->send();
                    $this->record->refresh();
                }),

            Actions\DeleteAction::make(),
        ];
    }
}
