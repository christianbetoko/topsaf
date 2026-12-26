<?php

namespace App\Livewire;

use Illuminate\Support\Str;
use Livewire\Component;
use Carbon\Carbon;
use App\Models\Product;

class Produit extends Component
{
     public $slug;



    public function mount( $slug){
       
        $this->slug = $slug;
    }
    public function render()
    {
            $produit=Product::where('slug',$this->slug)->firstOrFail();
        $image = $produit->images[0] ?? null;

        return view('livewire.produit', compact('produit'))
            ->title(trim($produit->name).' - TOP SANTÉ FUKANG')
            ->layoutData(array_filter([
                'description' => Str::limit(trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags(str_replace('<', ' <', (string) $produit->description))))), 155),
                'image' => $image ? asset('storage/'.$image) : null,
            ]));
    }
}
