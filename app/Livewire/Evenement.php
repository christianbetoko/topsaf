<?php

namespace App\Livewire;

use Illuminate\Support\Str;
use Livewire\Component;
use Carbon\Carbon;
use App\Models\Event;

class Evenement extends Component
{
    public $slug;



    public function mount( $slug){
       
        $this->slug = $slug;
    }
    public function render()
    {
            $event=Event::where('slug',$this->slug)->firstOrFail();
        $image = $event->images[0] ?? null;

        return view('livewire.evenement', compact('event'))
            ->title(trim($event->title).' - TOP SANTÉ FUKANG')
            ->layoutData(array_filter([
                'description' => Str::limit(trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags(str_replace('<', ' <', (string) $event->description))))), 155),
                'image' => $image ? asset('storage/'.$image) : null,
            ]));
    }
}
