<?php

namespace App\Livewire;

use App\Support\Gallery;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Galerie vidéos - TOP SANTÉ FUKANG')]
class GalerieVideos extends Component
{
    public function render()
    {
        return view('livewire.galerie-videos', ['videos' => Gallery::videos()]);
    }
}
