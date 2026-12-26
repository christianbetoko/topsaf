<div>
    <x-page-head title="Inscription" :lead="$formation->title" icon="pen" :crumbs="['Formations' => route('formations'), $formation->title => route('formation', $formation->slug)]" />
    <section class="section">
        <div class="wrap form-split">
            <form class="panel" wire:submit="submitForm" novalidate>
                <x-trap />
                <div class="panel-head"><x-badge-icon name="user" /><div><h2>Votre identité</h2></div></div>
                <div class="form">
                    <x-field name="prenom" label="Prénom" icon="user" autocomplete="given-name" />
                    <x-field name="nom" label="Nom" icon="user" autocomplete="family-name" />
                    <x-field name="postnom" label="Postnom" icon="user" optional />
                    <x-field name="date_naissance" label="Date de naissance" type="date" icon="calendar" optional autocomplete="bday" />
                    <x-field name="sexe" label="Sexe" :options="['Féminin', 'Masculin']" full />
                </div>
                <div class="panel-head panel-next"><x-badge-icon name="phone" /><div><h2>Vos coordonnées</h2></div></div>
                <div class="form">
                    <x-field name="telephone" label="Téléphone" type="tel" icon="phone" autocomplete="tel" placeholder="+243" />
                    <x-field name="email" label="Adresse e-mail" type="email" icon="mail" autocomplete="email" />
                    <x-field name="adresse" label="Adresse complète" icon="home" full autocomplete="street-address" placeholder="Avenue, numéro, commune, ville" />
                    <div class="full form-end"><x-submit>Envoyer mon inscription</x-submit><p class="consent"><x-picto name="shield" /><span>Vos informations servent uniquement à gérer votre inscription. <a href="{{ route('confidentialite') }}">En savoir plus</a></span></p></div>
                </div>
            </form>
            <aside class="aside">
                @if ($formation->image)<div class="card-img"><img src="{{ asset('storage/' . $formation->image) }}" alt=""></div>@endif
                <h2>{{ $formation->title }}</h2>
                <x-facts :rows="['calendar' => $formation->start_date ? \Carbon\Carbon::parse($formation->start_date)->translatedFormat('j F Y') : null, 'clock' => $formation->duration, 'pin' => $formation->location, 'tag' => $formation->price]" />
                <ol class="steps">
                    <li><x-badge-icon name="pen" />Vous remplissez ce formulaire</li>
                    <li><x-badge-icon name="mail" />Un e-mail confirme votre inscription</li>
                    <li><x-badge-icon name="phone" />Notre équipe vous contacte</li>
                </ol>
            </aside>
        </div>
    </section>
</div>
