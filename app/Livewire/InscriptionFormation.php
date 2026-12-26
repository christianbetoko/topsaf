<?php

namespace App\Livewire;

use App\Livewire\Concerns\WithAlerts;
use App\Models\Formation;
use App\Support\Emails;
use Carbon\Carbon;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Inscription - Formation - TOP SANTÉ FUKANG')]
class InscriptionFormation extends Component
{
    use WithAlerts;

    #[Locked]
    public $slug;

    public $prenom;

    public $nom;

    public $postnom;

    public $sexe;

    public $email;

    public $telephone;

    public $adresse;

    public $date_naissance;

    protected $rules = [
        'prenom' => 'required|string|max:255',
        'nom' => 'required|string|max:255',
        'postnom' => 'nullable|string|max:255',
        'sexe' => 'required|in:Masculin,Féminin',
        'date_naissance' => 'nullable|date|before:today',
        'email' => 'required|email|max:191|unique:inscription_formations,email',
        'telephone' => 'required|string|max:20|unique:inscription_formations,telephone',
        'adresse' => 'required|string|max:255',
    ];

    public function mount($slug): void
    {
        $this->slug = $slug;
    }

    public function submitForm(): void
    {
        $data = $this->validate();
        if ($this->tooMany('inscription', $data['email'])) {
            return;
        }

        if (! $this->isBot()) {
            $formation = $this->formation();
            // La colonne postnom n'accepte pas de valeur nulle
            $person = $formation->inscriptions()->create([...$data, 'postnom' => $data['postnom'] ?? '', 'date_naissance' => $data['date_naissance'] ?: null]);
            Emails::registration($person, $formation->title, [
                'Formation' => $formation->title,
                'Début' => $formation->start_date ? Carbon::parse($formation->start_date)->format('d/m/Y') : null,
                'Durée' => $formation->duration,
                'Lieu' => $formation->location,
            ], route('formation', $formation->slug));
        }

        $this->reset(array_keys($data));
        $this->alertSuccess('Inscription enregistrée', 'Notre équipe vous contactera pour la suite. Un e-mail de confirmation vous est adressé.');
    }

    private function formation(): Formation
    {
        return Formation::where('slug', $this->slug)->firstOrFail();
    }

    public function render()
    {

        return view('livewire.inscription-formation', ['formation' => $this->formation()]);
    }
}
