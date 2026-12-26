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

        $others = Product::where('is_active', true)->whereKeyNot($produit->id)->with('category')->latest()->get();
        // Même catégorie d'abord, puis le reste du catalogue
        $related = $others->sortBy(fn ($product) => $product->category_product_id === $produit->category_product_id ? 0 : 1)->take(4);

        return view('livewire.produit', compact('produit', 'related'))
            ->title(trim($produit->name).' - TOP SANTÉ FUKANG')
            ->layoutData(array_filter([
                'description' => Str::limit(trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags(str_replace('<', ' <', (string) $produit->description))))), 155),
                'image' => $image ? asset('storage/'.$image) : null,
            ]));
    }
}
