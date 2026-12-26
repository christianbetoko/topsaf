<?php

namespace App\Livewire;

use App\Models\Address;
use App\Models\Conference;
use App\Models\Product;
use App\Models\Slide;
use App\Models\Stat;
use App\Support\Gallery;
use Carbon\Carbon;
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
            'stats' => Stat::where('is_active', true)->orderByDesc('value')->take(5)->get(),
            'nextConference' => Conference::where('is_active', true)->where('_date', '>=', today())->orderBy('_date')->first(),
            'photos' => Gallery::photos()->take(4),
            'addressCount' => $addresses->count(),
            'cities' => $addresses->map->cityName()->filter()->countBy()->sortDesc()->keys(),
        ]);
    }
}
