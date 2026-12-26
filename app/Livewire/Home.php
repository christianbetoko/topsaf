<?php

namespace App\Livewire;

use App\Models\Address;
use App\Models\Conference;
use App\Models\Enterprise;
use App\Models\Event;
use App\Models\Product;
use App\Models\Slide;
use App\Support\Gallery;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('TOP SANTÉ FUKANG : santé, formation et entrepreneuriat en RDC')]
class Home extends Component
{
    public function render()
    {
        $addresses = Address::where('is_active', true)->get();

        return view('livewire.home', [
            // Une même image publiée plusieurs fois n'est montrée qu'une fois
            'slides' => Slide::where('is_active', true)->orderByDesc('id')->get()->unique('image')->take(5)->values(),
            'products' => Product::where('is_active', true)->with('category')->latest()->take(8)->get(),
            'nextConference' => Conference::schedule()[0]->first(fn (Conference $item) => $item->startsOn() !== null),
            'nextEvent' => Event::schedule(false)[0]->first(),
            'enterprise' => Enterprise::current(),
            'photos' => Gallery::photos()->take(4),
            'cities' => $addresses->map->cityName()->filter()->countBy()->sortDesc()->keys(),
        ]);
    }
}
