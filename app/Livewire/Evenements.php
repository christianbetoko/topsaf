<?php

namespace App\Livewire;

use App\Livewire\Concerns\SplitsSchedule;
use App\Models\Event;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Revivez nos événements - TOP SANTÉ FUKANG')]
class Evenements extends Component
{
    use SplitsSchedule;

    public function render()
    {
        // Un événement sans date est rangé avec les rencontres passées, comme avant
        [$coming, $past] = Event::schedule(false);

        return view('livewire.evenements', ['coming' => $coming, 'events' => $this->pageOf($past)]);
    }
}
