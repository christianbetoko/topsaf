<?php

namespace App\Livewire;

use App\Models\Address;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Nos adresses - TOP SANTÉ FUKANG')]
class NosAdresses extends Component
{
    public function render()
    {
        $addresses = Address::where('is_active', true)->get();

        return view('livewire.nos-adresses', [
            'count' => $addresses->count(),
            // Villes les mieux couvertes d'abord ; adresses sans ville à la fin
            'cities' => $addresses->groupBy(fn ($address) => $address->cityName() ?: 'Autres localités')
                ->sortBy(fn ($group, $city) => [$city === 'Autres localités', -$group->count(), $city]),
        ]);
    }
}
