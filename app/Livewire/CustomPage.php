<?php

namespace App\Livewire;

use App\Support\Pages;
use Livewire\Component;

/** Page créée dans l'administration. */
class CustomPage extends Component
{
    public string $slug;

    public function mount(string $slug): void
    {
        $this->slug = $slug;
    }

    public function render()
    {
        $page = Pages::added()->firstWhere('slug', $this->slug) ?? abort(404);

        return view('livewire.page', ['page' => Pages::custom($page)]);
    }
}
