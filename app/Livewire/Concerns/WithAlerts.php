<?php

namespace App\Livewire\Concerns;

use App\Support\English;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Jantinnerezo\LivewireAlert\Enums\Position;
use Jantinnerezo\LivewireAlert\LivewireAlert;

/** Alertes communes à tous les formulaires du site. Les couleurs viennent de topsaf.css (.swal2-popup). */
trait WithAlerts
{
    /** Champ piège, invisible pour les visiteurs : seuls les robots le remplissent. */
    public $website = '';

    /** Contrôle d'un champ dès que le visiteur le quitte. */
    public function updated($property): void
    {
        if (array_key_exists($property, $this->getRules())) {
            $this->validateOnly($property);
        }
    }

    protected function messages(): array
    {
        return [
            'required' => 'Ce champ est obligatoire.',
            'required_without' => 'Indiquez un numéro WhatsApp ou une adresse e-mail.',
            'regex' => 'Indiquez un numéro complet, par exemple +243 999 873 169.',
            'email' => 'Indiquez une adresse e-mail valide.',
            'max' => 'Ce champ est trop long (:max caractères au plus).',
            'date' => 'Indiquez une date valide.',
            'before' => 'La date de naissance doit être passée.',
            'in' => 'Choisissez une des réponses proposées.',
            'email.unique' => 'Cette adresse e-mail est déjà inscrite.',
            'telephone.unique' => 'Ce contact WhatsApp est déjà inscrit.',
        ];
    }

    public function validate($rules = null, $messages = [], $attributes = [])
    {
        try {
            return parent::validate($rules, $messages, $attributes);
        } catch (ValidationException $e) {
            $errors = $e->validator->errors();
            $count = count($errors->keys());
            (new LivewireAlert($this))
                ->title(English::t('Formulaire incomplet'))
                ->text(English::t($count > 1 ? $count.' champs sont à corriger.' : Str::limit((string) $errors->first(), 110)))
                ->warning()->toast()->position(Position::TopEnd)->timer(5500)
                ->withOptions(['showConfirmButton' => false])->show();

            throw $e;
        }
    }

    protected function alertSuccess(string $title, string $text): void
    {
        $this->alert($title, $text)->success()->show();
    }

    /** Un robot voit le même message qu'un visiteur, mais rien n'est enregistré ni envoyé. */
    protected function isBot(): bool
    {
        return filled($this->website);
    }

    /**
     * Vrai si trop de formulaires sont envoyés ; le visiteur en est averti.
     * Limite par adresse e-mail (personne ne peut inonder une boîte) et par connexion (plus large : elle peut être partagée).
     */
    protected function tooMany(string $form, string $email): bool
    {
        $byEmail = $form.':'.sha1(mb_strtolower($email));
        $byIp = $form.':'.request()->ip();
        if (! RateLimiter::tooManyAttempts($byEmail, 3) && ! RateLimiter::tooManyAttempts($byIp, 20)) {
            RateLimiter::hit($byEmail, 600);
            RateLimiter::hit($byIp, 600);

            return false;
        }
        $this->alert('Trop d’envois à la suite', 'Merci de patienter quelques minutes avant de réessayer.')->warning()->show();

        return true;
    }

    private function alert(string $title, string $text): LivewireAlert
    {
        return (new LivewireAlert($this))->title(English::t($title))->text(English::t($text))->withConfirmButton(English::t('Fermer'))->timer(9000);
    }
}
