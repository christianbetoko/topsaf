@props(['page', 'slides'])
{{-- Grand slider : l'ouverture du site, puis les images gérées dans « Slider d'accueil » --}}
@php($words = preg_split('/\s+/u', trim((string) $page->text('hero_title'))))
@php($last = array_pop($words))
@php($total = $slides->count() + 1)
<section class="slider" data-slider wire:ignore aria-roledescription="carrousel" aria-label="À la une">
    <div class="slider-track">
        <div class="slide is-on" role="group" aria-label="1 / {{ $total }}">
            <img class="slide-photo" src="{{ $page->photoOf('hero_photo') }}" alt="" fetchpriority="high">
            <x-arcs />
            <div class="wrap slide-text">
                <h1>{{ implode(' ', $words) }} <span class="mark">{{ $last }}<svg viewBox="0 0 300 22" preserveAspectRatio="none" aria-hidden="true"><path d="M5 15C70 4 190 3 295 12" pathLength="100" /></svg></span></h1>
                @if ($page->text('hero_text'))<p class="lead">{{ $page->text('hero_text') }}</p>@endif
                <div class="btn-row">
                    <a class="btn btn-green" href="{{ route('formations') }}"><x-picto name="cap" />Découvrir les formations</a>
                    <a class="btn btn-ghost" href="{{ route('produits') }}"><x-picto name="bottle" />Voir les produits</a>
                </div>
            </div>
        </div>
        @foreach ($slides as $slide)
            <div @class(['slide', 'is-small' => $slide->isSmall()]) role="group" aria-label="{{ $loop->iteration + 1 }} / {{ $total }}" inert>
                <img class="slide-photo" src="{{ $slide->photo() }}" alt="" loading="lazy">
                <x-arcs />
                <div class="wrap slide-text">
                    @if ($slide->title)<h2 @class(['is-long' => mb_strlen($slide->title) > 40])>{{ $slide->title }}</h2>@endif
                    @if ($slide->description)<p class="lead">{{ $slide->description }}</p>@endif
                    @if ($slide->url || $slide->video_url)
                        <div class="btn-row">
                            @if ($slide->url)<a class="btn btn-green" href="{{ $slide->url }}">{{ $slide->text_button ?: 'En savoir plus' }}</a>@endif
                            @if ($slide->video_url)<a class="btn btn-ghost" href="{{ $slide->video_url }}" target="_blank" rel="noopener noreferrer"><x-picto name="play" />Voir la vidéo</a>@endif
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
    @if ($total > 1)
        <div class="wrap slider-nav">
            <div class="slider-bars">@for ($i = 1; $i <= $total; $i++)<button type="button" aria-label="Image {{ $i }}" aria-current="{{ $i === 1 ? 'true' : 'false' }}"><span></span></button>@endfor</div>
            <button type="button" class="slider-btn" data-pause aria-label="Mettre en pause" aria-pressed="false"><i class="fa fa-pause" aria-hidden="true"></i></button>
            <button type="button" class="slider-btn" data-step="-1" aria-label="Image précédente"><i class="fa fa-chevron-left" aria-hidden="true"></i></button>
            <button type="button" class="slider-btn" data-step="1" aria-label="Image suivante"><i class="fa fa-chevron-right" aria-hidden="true"></i></button>
        </div>
    @endif
</section>
