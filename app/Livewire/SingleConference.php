<?php

namespace App\Livewire;

use Illuminate\Support\Str;
use Livewire\Component;
use Carbon\Carbon;
use App\Models\Conference;
class SingleConference extends Component
{
     public $slug;



    public function mount( $slug){
       
        $this->slug = $slug;
    }
    public function render()
    {
            $conference=Conference::where('slug',$this->slug)->firstOrFail();
        $image = $conference->image;

        return view('livewire.single-conference', compact('conference'))
            ->title(trim($conference->title).' - TOP SANTÉ FUKANG')
            ->layoutData(array_filter([
                'description' => Str::limit(trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags(str_replace('<', ' <', (string) $conference->description))))), 155),
                'image' => $image ? asset('storage/'.$image) : null,
            ]));
    }
}
