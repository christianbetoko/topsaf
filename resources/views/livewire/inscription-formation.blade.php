@php($page = \App\Support\Pages::get('inscription'))
<div>
    <x-page-head :page="$page" title="Inscription" :lead="$formation?->title" :crumbs="['Formations' => route('formations')] + ($formation ? [$formation->title => route('formation', $formation->slug)] : [])" />
    <section class="section">
        <div class="wrap form-split">
            <form class="panel" wire:submit="submitForm" novalidate>
                <x-trap />
                @if ($formations->isNotEmpty())
                    <div class="form" style="margin-bottom:34px"><div class="field full">
                        <label for="f-formation">Type de formation <small>facultatif</small></label>
                        <select id="f-formation" class="input" wire:model.live="formation_id">
                            <option value="">Je ne sais pas encore</option>
                            @foreach ($formations as $id => $title)<option value="{{ $id }}">{{ $title }}</option>@endforeach
                        </select>
                        @error('formation_id')<p class="error">{{ $message }}</p>@enderror
                    </div></div>
                @endif
                <div class="panel-head"><x-badge-icon name="user" /><div><h2>Votre identité</h2></div></div>
                <div class="form">
                    <x-field name="prenom" label="Prénom" icon="user" autocomplete="given-name" />
                    <x-field name="nom" label="Nom" icon="user" autocomplete="family-name" />
                    <x-field name="postnom" label="Post-nom" icon="user" optional />
                    <x-field name="date_naissance" label="Date de naissance" type="date" icon="calendar" optional autocomplete="bday" />
                    <x-field name="sexe" label="Sexe" :options="['Féminin', 'Masculin']" full />
                </div>
                <div class="panel-head panel-next"><x-badge-icon name="phone" /><div><h2>Vos coordonnées</h2></div></div>
                <div class="form">
                    <x-field name="telephone" label="Contact WhatsApp" type="tel" icon="phone" autocomplete="tel" placeholder="+243" />
                    <x-field name="email" label="Adresse e-mail" type="email" icon="mail" autocomplete="email" optional />
                    <x-field name="adresse" label="Adresse complète" icon="home" full autocomplete="street-address" placeholder="Avenue, numéro, commune, ville" />
                </div>
                <div class="panel-head panel-next"><x-badge-icon name="users" /><div><h2>Votre parrain</h2><p>Facultatif. La personne qui vous a invité.</p></div></div>
                <div class="form">
                    <x-field name="nom_parrain" label="Nom du parrain" icon="user" optional />
                    <x-field name="postnom_parrain" label="Post-nom du parrain" icon="user" optional />
                    <x-field name="code_parrain" label="Code parrain" icon="tag" optional />
                    <x-field name="whatsapp_parrain" label="Contact WhatsApp du parrain" type="tel" icon="phone" placeholder="+243" optional />
                    <div class="full form-end"><x-submit>Envoyer mon inscription</x-submit><p class="consent"><x-picto name="shield" /><span>Vos informations servent uniquement à gérer votre inscription. <a href="{{ route('confidentialite') }}">En savoir plus</a></span></p></div>
                </div>
            </form>
            <aside class="aside">
                @if ($formation)
                @if ($formation->image)<div class="card-img"><img src="{{ asset('storage/' . $formation->image) }}" alt=""></div>@endif
                <h2>{{ $formation->title }}</h2>
                <x-facts :rows="['calendar' => $formation->start_date ? \Carbon\Carbon::parse($formation->start_date)->translatedFormat('j F Y') : null, 'clock' => $formation->duration, 'pin' => $formation->location, 'tag' => $formation->price]" />
                @endif
                <ol class="steps">
                    @foreach ($page->list('steps') as $step)<li><x-badge-icon :name="$step['icon'] ?? 'check'" />{{ $step['title'] ?? '' }}</li>@endforeach
                </ol>
            </aside>
        </div>
    </section>
</div>
