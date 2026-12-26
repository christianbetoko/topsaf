<?php

namespace App\Livewire\Components;

use App\Livewire\Concerns\WithAlerts;
use App\Models\ContactInfo;
use App\Models\Enterprise;
use App\Models\NewletterSubscriber;
use App\Models\Social;
use App\Support\Emails;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;

class Footer extends Component
{
    use WithAlerts;

    public $email;

    protected $rules = ['email' => 'required|email|max:191'];

    public function subscribe(): void
    {
        $this->validate();
        if (! $this->canSubscribe() || $this->tooMany('newsletter', $this->email)) {
            return;
        }

        if (! $this->isBot()) {
            $subscriber = NewletterSubscriber::firstOrCreate(['email' => mb_strtolower($this->email)]);
            if ($subscriber->wasRecentlyCreated) {
                Emails::welcome($subscriber);
            }
        }
        $this->reset('email');
        $this->alertSuccess('Inscription enregistrée', 'Vous recevrez nos prochaines nouvelles par e-mail.');
    }

    /** Le formulaire reste caché tant que la migration n'a pas été lancée. */
    private function canSubscribe(): bool
    {
        return Schema::hasColumn('newletter_subscribers', 'email');
    }

    public function render()
    {
        return view('livewire.components.footer', [
            'socials' => Social::where('is_active', true)->get(),
            'contactInfo' => ContactInfo::general(),
            'enterprise' => Enterprise::current(),
            'canSubscribe' => $this->canSubscribe(),
        ]);
    }
}
