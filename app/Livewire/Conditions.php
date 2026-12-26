<?php

namespace App\Livewire;

use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Conditions d’utilisation - TOP SANTÉ FUKANG')]
class Conditions extends Component
{
    public function render()
    {
        return view('livewire.conditions');
    }
}
