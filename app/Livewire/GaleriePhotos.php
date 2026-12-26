<?php

namespace App\Livewire;

use App\Support\Gallery;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Galerie photos - TOP SANTÉ FUKANG')]
class GaleriePhotos extends Component
{
    public function render()
    {
        return view('livewire.galerie-photos', ['albums' => Gallery::albums()]);
    }
}
