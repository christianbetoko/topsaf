<?php

namespace App\Livewire;
use Illuminate\Support\Str;
use Livewire\Component;
use Carbon\Carbon;
use App\Models\Formation;
class SingleFormation extends Component
{
     
    public $slug;



    public function mount( $slug){
       
        $this->slug = $slug;
    }
    public function render()
    {
            $formation=Formation::where('slug',$this->slug)->firstOrFail();
        $image = $formation->image;

        return view('livewire.formation', compact('formation'))
            ->title(trim($formation->title).' - TOP SANTÉ FUKANG')
            ->layoutData(array_filter([
                'description' => Str::limit(trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags(str_replace('<', ' <', (string) $formation->description))))), 155),
                'image' => $image ? asset('storage/'.$image) : null,
            ]));
    }
}
