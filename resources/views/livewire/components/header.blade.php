@php
    $name = $enterprise->name ?? 'Top Santé Fukang';
    $english = app()->getLocale() === 'en';
    $menu = [
        'À propos' => ['about' => 'Qui sommes-nous', 'history' => 'Historique', 'nos-adresses' => 'Nos adresses', 'testimolnials' => 'Témoignages', 'faq' => 'Questions fréquentes'],
        'Activités' => ['formations' => 'Formations', 'conferences' => 'Conférences et BBS', 'evenements' => 'Événements'],
        'Galerie' => ['photos' => 'Albums photos', 'videos' => 'Vidéos'],
    ];
    $icons = ['about' => 'users', 'history' => 'clock', 'nos-adresses' => 'pin', 'testimolnials' => 'chat', 'faq' => 'search', 'formations' => 'cap', 'conferences' => 'mic', 'evenements' => 'calendar', 'photos' => 'photo', 'videos' => 'play'];
    $places = ['À propos' => 'about', 'Activités' => 'activities', 'Galerie' => 'gallery'];
    $extra = ['Activités' => ['formation', 'conference', 'evenement', 'inscription-formation', 'inscription-conference'], 'Galerie' => ['album']];
@endphp
<div class="head">
<div class="bar">
    <div class="wrap bar-in">
        @if ($whatsapp = \App\Support\WhatsApp::url($contactInfo?->whatsappNumber()))<a href="{{ $whatsapp }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"><i class="fa fa-whatsapp" aria-hidden="true"></i>{{ \App\Support\WhatsApp::pretty($contactInfo->whatsappNumber()) }}</a>@endif
        @if ($contactInfo?->email)<a class="bar-mail" href="mailto:{{ $contactInfo->email }}"><x-picto name="mail" /><span>{{ $contactInfo->email }}</span></a>@endif
        <div class="bar-tools">
            <a href="{{ \App\Http\Middleware\SiteLanguage::urlFor($english ? 'fr' : 'en') }}" hreflang="{{ $english ? 'fr' : 'en' }}" lang="{{ $english ? 'fr' : 'en' }}"><x-picto name="globe" />{{ $english ? 'Français' : 'English' }}</a>
            <button type="button" data-theme-toggle aria-pressed="false" aria-label="Mode sombre"><x-picto name="moon" /><x-picto name="sun" /><span>Mode sombre</span></button>
        </div>
    </div>
</div>
<header class="top">
    <div class="wrap top-in">
        <a class="brand" href="{{ route('home') }}" aria-label="{{ $name }}, accueil"><img src="{{ \App\Models\Enterprise::logoUrl($enterprise) }}" alt="" width="64" height="64"></a>
        <button type="button" class="burger" aria-expanded="false" aria-controls="menu"><i class="fa fa-bars" aria-hidden="true"></i><span>Menu</span></button>
        <nav class="nav" id="menu" aria-label="Navigation principale">
            <ul>
                <li><a href="{{ route('home') }}" @class(['is-on' => request()->routeIs('home')])>Accueil</a></li>
                @foreach ($menu as $label => $links)
                    @php($added = \App\Support\Pages::added($places[$label]))
                    <li>
                        <button type="button" aria-expanded="false" @class(['nav-toggle', 'is-on' => request()->routeIs(...array_keys($links), ...($extra[$label] ?? [])) || $added->contains('slug', request()->route('slug')) && request()->routeIs('page')])>{{ $label }} <i class="fa fa-chevron-down" aria-hidden="true"></i></button>
                        <ul class="sub">
                            @foreach ($links as $route => $text)
                                <li><a href="{{ route($route) }}" @class(['is-on' => request()->routeIs($route)]) @if (request()->routeIs($route)) aria-current="page" @endif><x-picto :name="$icons[$route]" />{{ $text }}</a></li>
                            @endforeach
                            @foreach ($added as $item)
                                <li><a href="{{ $item->url() }}"><x-picto :name="$item->icon ?: 'leaf'" />{{ \App\Support\Pages::custom($item)->title() }}</a></li>
                            @endforeach
                        </ul>
                    </li>
                @endforeach
                @if (Route::has('actualites'))<li><a href="{{ route('actualites') }}" @class(['is-on' => request()->routeIs('actualites', 'actualite')])>Actualités</a></li>@endif
                <li><a href="{{ route('produits') }}" @class(['is-on' => request()->routeIs('produits', 'produit')])>Produits</a></li>
                <li><a class="btn" href="{{ route('contact') }}">Nous contacter</a></li>
            </ul>
        </nav>
        @if ($enterprise?->logo2)<a class="brand brand-right" href="{{ route('home') }}" aria-label="Fukang Healthcare, accueil"><img src="{{ \App\Models\Enterprise::logoUrl($enterprise, 'logo2') }}" alt="" width="96" height="55"></a>@endif
    </div>
</header>
</div>
