@props(['title', 'text' => null])
<section class="call">
    <div class="call-photo" aria-hidden="true"><img src="{{ \App\Support\PageContent::photo('salle') }}" alt="" loading="lazy"><x-arcs /></div>
    <div class="wrap">
        <h2>{{ $title }}</h2>
        @if ($text)<p class="lead">{{ $text }}</p>@endif
        <div class="btn-row">
            <a class="btn btn-green" href="{{ route('contact') }}"><x-picto name="chat" />Nous contacter</a>
            <a class="btn btn-ghost" href="{{ route('nos-adresses') }}"><x-picto name="pin" />Voir nos adresses</a>
        </div>
    </div>
</section>
