<?php

namespace App\Livewire;

use App\Models\NewletterSubscriber;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;

/** Un bouton à confirmer : certaines messageries ouvrent seules les liens reçus. */
#[Title('Désinscription - TOP SANTÉ FUKANG')]
class Desinscription extends Component
{
    #[Locked]
    public int $subscriber;

    public bool $done = false;

    public function mount(int $subscriber): void
    {
        $this->subscriber = $subscriber;
    }

    public function leave(): void
    {
        NewletterSubscriber::whereKey($this->subscriber)->delete();
        $this->done = true;
    }

    public function render()
    {
        return view('livewire.desinscription');
    }
}
