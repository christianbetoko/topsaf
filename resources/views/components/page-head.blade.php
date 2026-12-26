@props(['title', 'lead' => null, 'crumbs' => [], 'icon' => 'leaf'])
{{-- Bandeau commun à toutes les pages intérieures --}}
<header class="page-head">
    <div class="wrap">
        <nav aria-label="Fil d’Ariane">
            <ol class="crumbs" style="list-style:none; padding:0; margin-top:0;">
                <li><a href="{{ route('home') }}">Accueil</a></li>
                @foreach ($crumbs as $label => $url)
                    <li><a href="{{ $url }}">{{ $label }}</a></li>
                @endforeach
                <li><span aria-current="page">{{ $title }}</span></li>
            </ol>
        </nav>
        <h1 @class(['is-long' => mb_strlen($title) > 30])>{{ $title }}</h1>
        @if ($lead)<p class="lead">{{ $lead }}</p>@endif
    </div>
    <div class="head-mark"><x-arcs /><x-picto :name="$icon" /></div>
</header>
