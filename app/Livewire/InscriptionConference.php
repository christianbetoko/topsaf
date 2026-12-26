<?php

namespace App\Livewire;

use App\Livewire\Concerns\WithAlerts;
use App\Models\Conference;
use App\Support\Emails;
use App\Support\WhatsApp;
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

    public $nom_parrain;

    public $postnom_parrain;

    public $whatsapp_parrain;

    protected $rules = [
        'nom_parrain' => 'nullable|string|max:255',
        'postnom_parrain' => 'nullable|string|max:255',
        'whatsapp_parrain' => ['nullable', 'string', WhatsApp::RULE],
        'prenom' => 'required|string|max:255',
        'nom' => 'required|string|max:255',
        'postnom' => 'nullable|string|max:255',
        'sexe' => 'required|in:Masculin,Féminin',
        'code_parrain' => 'nullable|string|max:255',
        'email' => 'nullable|email|max:191|unique:inscription_conferences,email',
        'telephone' => ['required', 'string', WhatsApp::RULE, 'unique:inscription_conferences,telephone'],
        'adresse' => 'required|string|max:255',
    ];

    public function mount($slug): void
    {
        $this->slug = $slug;
        if ($this->conference()->isPast()) {
            $this->redirect(route('conference', $slug));
        }
    }

    public function submitForm(): void
    {
        $data = $this->validate();
        if ($this->tooMany('inscription', $data['telephone'])) {
            return;
        }

        if (! $this->isBot()) {
            $conference = $this->conference();
            // La colonne postnom n'accepte pas de valeur nulle
            $person = $conference->inscriptions()->create([...array_filter($data), 'postnom' => $data['postnom'] ?? '']);
            Emails::registration($person, $conference->title, [
                'Conférence' => $conference->title,
                'Date' => $conference->dateLabel(),
                'Lieu' => $conference->location,
            ], route('conference', $conference->slug));
        }

        $this->reset(array_keys($data));
        $this->alertSuccess('Inscription enregistrée', 'Notre équipe vous contactera pour la suite. Si vous avez indiqué un e-mail, une confirmation vous est adressée.');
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
