<div>
    <x-page-head icon="pin" title="Nos adresses" :lead="$count . ' lieux d’accueil en République démocratique du Congo.'" />
    <section class="section">
        <div class="wrap">
            @if ($count)
                <div class="field search" wire:ignore>
                    <label for="address-search">Chercher une ville, une commune ou une avenue</label>
                    <input id="address-search" class="input" type="search" placeholder="Par exemple : Lubumbashi" autocomplete="off">
                </div>
                @foreach ($cities as $city => $addresses)
                    <section class="city">
                        <h2><x-picto name="pin" />{{ $city }}</h2>
                        <ul>
                            @foreach ($addresses as $address)
                                <li>
                                    <div><strong>{{ trim($address->name) }}</strong>{{ trim((string) $address->address) }}</div>
                                    <a class="link" href="{{ $address->mapUrl() }}" target="_blank" rel="noopener noreferrer" aria-label="Itinéraire vers {{ trim($address->name) }}"><i class="fa fa-map-marker" aria-hidden="true"></i> Itinéraire</a>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endforeach
                <div id="address-none" hidden><x-empty title="Aucune adresse trouvée">Essayez une autre ville, ou demandez-nous l’équipe la plus proche.</x-empty></div>
            @else
                <x-empty title="Aucune adresse publiée">Contactez-nous pour connaître le lieu d’accueil le plus proche.</x-empty>
            @endif
        </div>
    </section>
    <x-call title="Pas d’adresse près de chez vous ?" text="Écrivez-nous : nous vous mettrons en relation avec l’équipe la plus proche." />
</div>
