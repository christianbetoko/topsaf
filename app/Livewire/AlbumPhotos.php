<?php

namespace App\Livewire;

use App\Support\Gallery;
use Livewire\Attributes\Locked;
use Livewire\Component;

class AlbumPhotos extends Component
{
    #[Locked]
    public string $slug;

    public function mount(string $slug): void
    {
        $this->slug = $slug;
    }

    public function render()
    {
        $album = Gallery::albums()->get($this->slug) ?? abort(404);

        return view('livewire.album-photos', ['album' => $album])
            ->title($album['title'].' - TOP SANTÉ FUKANG')
            ->layoutData(['image' => asset('storage/'.$album['photos'][0]['image'])]);
    }
}
