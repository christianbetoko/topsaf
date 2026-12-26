@props(['title', 'lead', 'updated', 'sections', 'brief' => []])
{{-- Pages légales : $sections = [identifiant => [titre, contenu HTML]] --}}
<div>
    <x-page-head icon="shield" :title="$title" :lead="$lead" />
    <section class="section">
        <ul class="wrap brief">@foreach ($brief as $icon => $text)<li class="reveal"><x-badge-icon :name="$icon" />{{ $text }}</li>@endforeach</ul>
        <div class="wrap legal">
            <nav class="legal-nav" aria-label="Sommaire">@foreach ($sections as $id => [$heading])<a href="#{{ $id }}">{{ $heading }}</a>@endforeach</nav>
            <div class="prose">
                @foreach ($sections as $id => [$heading, $html])
                    <h2 id="{{ $id }}">{{ $heading }}</h2>
                    <div class="prose">{!! $html !!}</div>
                @endforeach
                <p style="margin-top:3em">Dernière mise à jour : {{ $updated }}.</p>
            </div>
        </div>
    </section>
</div>
