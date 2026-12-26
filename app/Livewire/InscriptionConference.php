<?php

namespace App\Livewire;

use App\Livewire\Concerns\WithAlerts;
use App\Models\Conference;
use App\Support\Emails;
use Carbon\Carbon;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Inscription - Conférence - TOP SANTÉ FUKANG')]
class InscriptionConference extends Component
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

    public $code_parrain;

    protected $rules = [
        'prenom' => 'required|string|max:255',
        'nom' => 'required|string|max:255',
        'postnom' => 'nullable|string|max:255',
        'sexe' => 'required|in:Masculin,Féminin',
        'code_parrain' => 'nullable|string|max:255',
        'email' => 'required|email|max:191|unique:inscription_conferences,email',
        'telephone' => 'required|string|max:20|unique:inscription_conferences,telephone',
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
            $conference = $this->conference();
            // La colonne postnom n'accepte pas de valeur nulle
            $person = $conference->inscriptions()->create([...$data, 'postnom' => $data['postnom'] ?? '', 'code_parrain' => $data['code_parrain'] ?: null]);
            Emails::registration($person, $conference->title, [
                'Conférence' => $conference->title,
                'Date' => $conference->_date ? Carbon::parse($conference->_date)->format('d/m/Y') : null,
                'Lieu' => $conference->location,
            ], route('conference', $conference->slug));
        }

        $this->reset(array_keys($data));
        $this->alertSuccess('Inscription enregistrée', 'Notre équipe vous contactera pour la suite. Un e-mail de confirmation vous est adressé.');
    }

    private function conference(): Conference
    {
        return Conference::where('slug', $this->slug)->firstOrFail();
    }

    public function render()
    {

        return view('livewire.inscription-conference', ['conference' => $this->conference()]);
    }
}
