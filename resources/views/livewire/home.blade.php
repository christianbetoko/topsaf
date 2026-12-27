@php($page = \App\Support\Pages::get('home'))
<div>
    <x-slider :page="$page" :slides="$slides" />

    <x-figures />
    <x-blocks :page="$page" place="before" />

    <section class="section">
        <div class="wrap">
            <div class="section-head">
                <h2>{{ $page->text('domains_title') }}</h2>
            </div>
            <div class="domains">
                <article class="domain reveal">
                    <div class="domain-packs" aria-hidden="true">
                        @foreach ($products->filter(fn ($p) => ! empty($p->images))->take(3) as $product)<img src="{{ asset('storage/' . $product->images[0]) }}" alt="" loading="lazy">@endforeach
                    </div>
                    <div class="domain-text">
                        <x-badge-icon name="heart" /><h3>{{ $page->text('health_title') }}</h3>
                        <p>{{ $page->text('health_text') }}</p>
                        <a class="link" href="{{ route('produits') }}">Voir les produits</a>
                    </div>
                </article>
                <article class="domain reveal">
                    <x-arcs />
                    <div class="domain-text">
                        <x-badge-icon name="cap" /><h3>{{ $page->text('training_title') }}</h3>
                        <p>{{ $page->text('training_text') }}</p>
                        <a class="link" href="{{ route('formations') }}">Voir les programmes</a>
                    </div>
                </article>
                <article class="domain reveal">
                    <img class="domain-photo" src="{{ $page->photoOf('bbs_photo') }}" alt="Le public d’une conférence BBS à Kinshasa" loading="lazy">
                    <div class="domain-text">
                        <x-badge-icon name="mic" /><h3>{{ $page->text('bbs_title') }}</h3>
                        <p>{{ $page->text('bbs_text') }}</p>
                        @if ($nextConference)
                            <a class="link" href="{{ route('conference', $nextConference->slug) }}">Prochaine rencontre : {{ $nextConference->dateLabel() }}</a>
                        @elseif ($nextEvent)
                            <a class="link" href="{{ route('evenement', $nextEvent->slug) }}">Prochaine rencontre : {{ $nextEvent->dateLabel() }}</a>
                        @else
                            <a class="link" href="{{ route('evenements') }}">Revivre nos événements</a>
                        @endif
                    </div>
                </article>
            </div>
        </div>
    </section>

    @if ($articles->isNotEmpty())
        <section class="section section-tint">
            <div class="wrap">
                <div class="section-head section-head-row">
                    <div><h2>{{ $page->text('news_title') }}</h2></div>
                    <a class="btn btn-line" href="{{ route('actualites') }}">Toutes les actualités</a>
                </div>
                <div class="grid">@foreach ($articles as $article)<x-article-card :article="$article" level="h3" />@endforeach</div>
            </div>
        </section>
        <div class="section-gap"></div>
    @endif

    <x-split :page="$page" name="story" flip>
        <ul class="pillars">@foreach ($page->list('pillars') as $item)<li><x-badge-icon :name="$item['icon'] ?? 'check'" />{{ $item['title'] ?? '' }}</li>@endforeach</ul>
        <div class="btn-row"><a class="btn" href="{{ route('about') }}">Mieux nous connaître</a></div>
    </x-split>

    @if ($enterprise?->mission || $enterprise?->vision)<x-mission :enterprise="$enterprise" class="home-duo" />@endif

    @if ($products->isNotEmpty())
        <section class="section section-tint">
            <div class="wrap">
                <div class="section-head section-head-row">
                    <div><h2>{{ $page->text('products_title') }}</h2></div>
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
            <div class="section-head"><h2>{{ $page->text('dates_title') }}</h2></div>
            <x-dates />
            <div class="btn-row"><a class="btn btn-line" href="{{ route('history') }}">Lire notre histoire</a></div>
        </div>
    </section>

    <x-part :page="$page" name="tips" look="panel" />

    @if ($cities->isNotEmpty())
        <section class="section section-tint">
            <div class="wrap">
                <div class="section-head section-head-row">
                    <div>
                        <h2>{{ $page->text('cities_title') }}</h2>
                        <p class="lead">{{ $page->text('cities_text') }}</p>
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
                    <div><h2>{{ $page->text('photos_title') }}</h2></div>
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

    <x-quotes :title="$page->text('quotes_title')" />
    <x-ending :page="$page" />
</div>
