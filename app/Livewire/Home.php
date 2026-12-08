<?php

namespace App\Livewire;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\Attributes\Title;
use App\Models\Product;
use App\Models\Slide;
use App\Models\Enterprise;
use App\Models\Stat;
#[Title('Accueil - TOP SANTÉ FUKANG')]
class Home extends Component
{
    public function render()
    {
        Carbon::setLocale('fr');
         $slides = Slide::where('is_active', true)->get();
         $products = Product::where('is_active', true)
             ->with('category')
             ->latest()
             ->take(4)
             ->get();
         $stats = Stat::where('is_active', true)->get();
         $enterprise = Enterprise::first();

         
         return view('livewire.home', compact('slides', 'products', 'enterprise', 'stats'));
      
    }
}
