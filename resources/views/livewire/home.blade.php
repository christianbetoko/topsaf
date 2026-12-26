<div>
    <section class="hero">
        <div class="wrap hero-in">
            <div>
                <h1>Prendre soin de soi, apprendre, <span class="mark">entreprendre.<svg viewBox="0 0 300 22" preserveAspectRatio="none" aria-hidden="true"><path d="M5 15C70 4 190 3 295 12" pathLength="100" /></svg></span></h1>
                <p class="lead">Médecine naturelle, formation et entrepreneuriat en République démocratique du Congo, depuis 2010.</p>
                <div class="btn-row">
                    <a class="btn" href="{{ route('formations') }}"><x-picto name="cap" />Découvrir les formations</a>
                    <a class="btn btn-line" href="{{ route('produits') }}"><x-picto name="bottle" />Voir les produits</a>
                </div>
            </div>
            <div class="ring" data-slides wire:ignore>
                <div class="ring-stage">
                    <x-arcs />
                    <div class="orbit" aria-hidden="true">@foreach (['heart', 'cap', 'rocket', 'coins'] as $icon)<span style="--turn: {{ $loop->index * 90 - 62 }}deg"><x-badge-icon :name="$icon" /></span>@endforeach</div>
                    <div class="ring-photo">
                        @forelse ($slides as $slide)
                            <img src="{{ asset('storage/' . $slide->image) }}" alt="{{ $slide->description ?: $slide->title }}" @class(['is-on' => $loop->first]) @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif>
                        @empty
                            <img class="is-on" src="{{ asset('assets/img/photos/public-bbs.webp') }}" alt="Le public d’une conférence Top Santé Fukang à Kinshasa" fetchpriority="high">
                        @endforelse
                    </div>
                </div>
                @if ($slides->isNotEmpty())
                    <div class="slide-notes">
                        @foreach ($slides as $slide)
                            <div @class(['slide-note', 'is-on' => $loop->first])>
                                <strong>{{ $slide->title }}</strong>
                                @if ($slide->description)<p>{{ $slide->description }}</p>@endif
                                @if ($slide->url && $slide->text_button)<a class="link" href="{{ $slide->url }}">{{ $slide->text_button }}</a>@endif
                                @if ($slide->video_url)<a class="link" href="{{ $slide->video_url }}" target="_blank" rel="noopener noreferrer"><i class="fa fa-play" aria-hidden="true"></i> Voir la vidéo</a>@endif
                            </div>
                        @endforeach
                        @if ($slides->count() > 1)
                            <div class="slide-nav">
                                @foreach ($slides as $slide)<button type="button" aria-label="Image {{ $loop->iteration }}" aria-current="{{ $loop->first ? 'true' : 'false' }}"></button>@endforeach
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </section>

    @if ($stats->isNotEmpty())
        <section class="figures wrap" aria-label="Top Santé Fukang en chiffres">
            <x-arcs />
            <ul class="stats">
                @foreach ($stats as $stat)
                    @php($label = \Illuminate\Support\Str::ascii(mb_strtolower($stat->name)))
                    @php($icon = collect(['form' => 'cap', 'membre' => 'users', 'client' => 'users', 'voiture' => 'car', 'prix' => 'gift', 'conf' => 'mic', 'bbs' => 'mic', 'produit' => 'bottle', 'adresse' => 'pin', 'pays' => 'pin'])->first(fn ($icon, $word) => str_contains($label, $word), 'heart'))
                    <li><x-picto :name="$icon" /><b><span data-up="{{ (int) $stat->value }}">{{ number_format((float) $stat->value, 0, ',', "\u{202f}") }}</span>+</b><span>{{ $stat->name }}</span></li>
                @endforeach
            </ul>
        </section>
    @endif

    <section class="section">
        <div class="wrap">
            <div class="section-head">
                <h2>Trois façons d’avancer avec nous</h2>
            </div>
            <div class="domains">
                <article class="domain reveal">
                    <div class="domain-packs" aria-hidden="true">
                        @foreach ($products->filter(fn ($p) => ! empty($p->images))->take(3) as $product)<img src="{{ asset('storage/' . $product->images[0]) }}" alt="" loading="lazy">@endforeach
                    </div>
                    <div class="domain-text">
                        <x-badge-icon name="heart" /><h3>La santé au naturel</h3>
                        <p>Compléments et soins de notre partenaire Fukang Healthcare.</p>
                        <a class="link" href="{{ route('produits') }}">Voir les produits</a>
                    </div>
                </article>
                <article class="domain reveal">
                    <x-arcs />
                    <div class="domain-text">
                        <x-badge-icon name="cap" /><h3>La formation</h3>
                        <p>Santé, finances, entreprise et développement personnel.</p>
                        <a class="link" href="{{ route('formations') }}">Voir les programmes</a>
                    </div>
                </article>
                <article class="domain reveal">
                    <img class="domain-photo" src="{{ asset('assets/img/photos/public-bbs-large.webp') }}" alt="Le public d’une conférence BBS à Kinshasa" loading="lazy">
                    <div class="domain-text">
                        <x-badge-icon name="mic" /><h3>Les conférences Business &amp; Santé</h3>
                        <p>Le Big Business Show réunit nos membres à Kinshasa, à Lubumbashi et ailleurs.</p>
                        @if ($nextConference)
                            <a class="link" href="{{ route('conference', $nextConference->slug) }}">Prochaine rencontre : {{ \Carbon\Carbon::parse($nextConference->_date)->translatedFormat('j F Y') }}</a>
                        @else
                            <a class="link" href="{{ route('evenements') }}">Revivre nos événements</a>
                        @endif
                    </div>
                </article>
            </div>
        </div>
    </section>

    @if ($products->isNotEmpty())
        <section class="section section-tint">
            <div class="wrap">
                <div class="section-head section-head-row">
                    <div><h2>Les produits Fukang</h2></div>
                    <a class="btn btn-line" href="{{ route('produits') }}">Tout le catalogue</a>
                </div>
                <div class="grid grid-4">
                    @foreach ($products as $product)<x-product-card :product="$product" level="h3" />@endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="section">
        <div class="wrap">
            <div class="section-head"><h2>Un parcours commencé en 2010</h2></div>
            <x-dates />
            <div class="btn-row"><a class="btn btn-line" href="{{ route('history') }}">Lire notre histoire</a></div>
        </div>
    </section>

    @if ($cities->isNotEmpty())
        <section class="section section-tint">
            <div class="wrap">
                <div class="section-head section-head-row">
                    <div>
                        <h2>{{ $addressCount }} adresses à travers la RDC</h2>
                        <p class="lead">Une équipe vous accueille près de chez vous.</p>
                    </div>
                    <a class="btn" href="{{ route('nos-adresses') }}">Trouver une adresse</a>
                </div>
                <p class="cities">@foreach ($cities as $city)<span>{{ $city }}</span> @endforeach</p>
            </div>
        </section>
    @endif

    @if ($photos->isNotEmpty())
        <section class="section">
            <div class="wrap">
                <div class="section-head section-head-row">
                    <div><h2>Nos moments forts</h2></div>
                    <div class="btn-row" style="margin:0"><a class="btn btn-line" href="{{ route('photos') }}"><x-picto name="photo" />Photos</a><a class="btn btn-line" href="{{ route('videos') }}"><x-picto name="play" />Vidéos</a></div>
                </div>
                <div class="mosaic">
                    @foreach ($photos as $photo)
                        <button type="button" data-zoom="{{ asset('storage/' . $photo['image']) }}" data-caption="{{ $photo['title'] }}"><img src="{{ asset('storage/' . $photo['image']) }}" alt="{{ $photo['title'] }}" loading="lazy"><span><x-picto name="search" />{{ $photo['title'] }}</span></button>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <x-call />
</div>
