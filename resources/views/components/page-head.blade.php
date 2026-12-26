@props(['page', 'title' => null, 'lead' => null, 'crumbs' => [], 'points' => null])
{{-- Bandeau commun à toutes les pages intérieures : photo découpée par les arcs du logo, puis repères --}}
@php($heading = $title ?? $page->title())
@php($intro = $title === null ? $page->lead() : $lead)
@php($points = $points ?? ($title === null ? $page->list('points') : []))
<header @class(['page-head', 'has-points' => $points])>
    <div class="head-photo"><img src="{{ $page->image() }}" alt="" fetchpriority="high"><x-arcs /><x-badge-icon :name="$page->icon()" /></div>
    <div class="wrap">
        <div class="head-text">
            <nav aria-label="Fil d’Ariane">
                <ol class="crumbs">
                    <li><a href="{{ route('home') }}">Accueil</a></li>
                    @foreach ($crumbs as $label => $url)
                        <li><a href="{{ $url }}">{{ $label }}</a></li>
                    @endforeach
                    <li><span aria-current="page">{{ $heading }}</span></li>
                </ol>
            </nav>
            <h1 @class(['is-long' => mb_strlen($heading) > 24])>{{ $heading }}</h1>
            @if ($intro)<p class="lead">{{ $intro }}</p>@endif
        </div>
    </div>
</header>
@if ($points)
    <div class="wrap"><ul class="points">
        @foreach ($points as $point)
            @php($url = str_starts_with($point['url'] ?? '', '#') ? $point['url'] : \App\Support\PageContent::link($point['url'] ?? null))
            <li><x-badge-icon :name="$point['icon'] ?? 'leaf'" /><div>
                @if ($url)<a href="{{ $url }}">{{ $point['title'] ?? '' }}</a>@else<strong>{{ $point['title'] ?? '' }}</strong>@endif
                @if (filled($point['text'] ?? null))<span>{{ $point['text'] }}</span>@endif
            </div></li>
        @endforeach
    </ul></div>
@endif
<x-blocks :page="$page" place="before" />
