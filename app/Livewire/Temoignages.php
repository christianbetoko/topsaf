<?php

namespace App\Livewire;
use Carbon\Carbon;
use App\Models\Temoignage;
use Livewire\Component;
use Livewire\Attributes\Title;
use Livewire\WithPagination;
#[Title('Témoignages - TOP SANTÉ FUKANG')]
class Temoignages extends Component
{
    use WithPagination;
    public function paginationView(): string
    {
        return 'partials.pagination';
    }

    public function render()
    {
         $paginate=6;
         $temoignages = Temoignage::where('is_active', true)->paginate($paginate);
        return view('livewire.temoignages', compact('temoignages'));
    }
}
