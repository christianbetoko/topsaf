<?php

namespace App\Livewire;

use App\Livewire\Concerns\WithAlerts;
use App\Models\Formation;
use App\Models\InscriptionFormation as FormationPerson;
use App\Support\Emails;
use App\Support\WhatsApp;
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

    public $nom_parrain;

    public $postnom_parrain;

    public $whatsapp_parrain;

    public $code_parrain;

    public $formation_id;

    protected $rules = [
        'nom_parrain' => 'nullable|string|max:255',
        'postnom_parrain' => 'nullable|string|max:255',
        'whatsapp_parrain' => ['nullable', 'string', WhatsApp::RULE],
        'code_parrain' => 'nullable|string|max:255',
        'formation_id' => 'nullable|integer|exists:formations,id',
        'prenom' => 'required|string|max:255',
        'nom' => 'required|string|max:255',
        'postnom' => 'nullable|string|max:255',
        'sexe' => 'required|in:Masculin,Féminin',
        'date_naissance' => 'nullable|date|before:today',
        'email' => 'nullable|email|max:191|unique:inscription_formations,email',
        'telephone' => ['required', 'string', WhatsApp::RULE, 'unique:inscription_formations,telephone'],
        'adresse' => 'required|string|max:255',
    ];

    public function mount($slug = null): void
    {
        $this->slug = $slug;
        $this->formation_id = $slug ? Formation::where('slug', $slug)->firstOrFail()->id : null;
    }

    public function submitForm(): void
    {
        $data = $this->validate();
        if ($this->tooMany('inscription', $data['telephone'])) {
            return;
        }

        if (! $this->isBot()) {
            $formation = $this->formation();
            // La colonne postnom n'accepte pas de valeur nulle
            $person = FormationPerson::create([...array_filter($data), 'postnom' => $data['postnom'] ?? '']);
            Emails::registration($person, $formation->title ?? 'Formation à préciser', [
                'Formation' => $formation?->title,
                'Début' => $formation?->start_date ? Carbon::parse($formation->start_date)->format('d/m/Y') : null,
                'Durée' => $formation?->duration,
                'Lieu' => $formation?->location,
            ], $formation ? route('formation', $formation->slug) : route('formations'));
        }

        $this->reset(array_keys(array_diff_key($data, ['formation_id' => ''])));
        $this->alertSuccess('Inscription enregistrée', 'Notre équipe vous contactera pour la suite. Si vous avez indiqué un e-mail, une confirmation vous est adressée.');
    }

    private function formation(): ?Formation
    {
        return $this->formation_id ? Formation::find($this->formation_id) : null;
    }

    public function render()
    {
        return view('livewire.inscription-formation', [
            'formation' => $this->formation(),
            'formations' => Formation::where('is_active', true)->orWhere('id', $this->formation_id)->orderBy('title')->pluck('title', 'id'),
        ]);
    }
}
