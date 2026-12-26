<?php

namespace App\Livewire;

use App\Livewire\Concerns\SplitsSchedule;
use App\Models\Conference;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Conférences et BBS - TOP SANTÉ FUKANG')]
class Conferences extends Component
{
    use SplitsSchedule;

    public function render()
    {
        [$coming, $past] = Conference::schedule();

        return view('livewire.conferences', ['conferences' => $coming, 'past' => $this->pageOf($past)]);
    }
}
