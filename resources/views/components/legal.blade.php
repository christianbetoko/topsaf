@props(['page'])
{{-- Pages légales : articles modifiables dans l'administration --}}
@php($chapters = $page->list('chapters'))
<div>
    <x-page-head :page="$page" />
    <section class="section">
        <div class="wrap legal">
            <nav class="legal-nav" aria-label="Sommaire">@foreach ($chapters as $chapter)<a href="#article-{{ $loop->iteration }}">{{ $chapter['title'] ?? '' }}</a>@endforeach</nav>
            <div class="legal-text">
                @foreach ($chapters as $chapter)
                    <article class="chapter"><h2 id="article-{{ $loop->iteration }}">{{ $chapter['title'] ?? '' }}</h2><div class="prose">{{ \App\Support\PageContent::rich($chapter['html'] ?? '') }}</div></article>
                @endforeach
                @if ($page->text('updated'))<p>Dernière mise à jour : {{ $page->text('updated') }}.</p>@endif
            </div>
        </div>
    </section>
    <x-blocks :page="$page" place="after" />
</div>
