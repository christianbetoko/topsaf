<?php

namespace App\Livewire;

use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Politique de confidentialité - TOP SANTÉ FUKANG')]
class Confidentialite extends Component
{
    public function render()
    {
        return view('livewire.confidentialite');
    }
}
