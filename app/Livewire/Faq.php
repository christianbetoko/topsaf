<?php

namespace App\Livewire;

use App\Models\Address;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Questions fréquentes - TOP SANTÉ FUKANG')]
class Faq extends Component
{
    public function render()
    {
        return view('livewire.faq', ['addressCount' => Address::where('is_active', true)->count()]);
    }
}
