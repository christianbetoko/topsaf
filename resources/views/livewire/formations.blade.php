@php($page = \App\Support\Pages::get('formations'))
<div>
    <x-page-head :page="$page" />
    <section class="section">
        <div class="wrap">
            @if ($page->text('list_title'))<div class="section-head"><h2>{{ $page->text('list_title') }}</h2>@if ($page->text('list_text'))<p class="lead">{{ $page->text('list_text') }}</p>@endif</div>@endif
            @if ($formations->count())
                <div class="grid">
                    @foreach ($formations as $formation)
                        @php($dates = collect([$formation->start_date, $formation->end_date])->filter()->map(fn ($date) => \Carbon\Carbon::parse($date)->translatedFormat('j M Y'))->implode(' – '))
                        <x-card :title="$formation->title" :url="route('formation', $formation->slug)" :image="$formation->image" icon="cap" :tag="$dates ?: null" wire:key="formation-{{ $formation->id }}">
                            @if ($text = \App\Support\PageContent::excerpt($formation->description))<p>{{ $text }}</p>@endif
                            <x-facts :rows="['user' => $formation->instructor, 'clock' => $formation->duration, 'pin' => $formation->location, 'tag' => $formation->price]" />
                            <div class="btn-row"><a class="btn" href="{{ route('inscription-formation', $formation->slug) }}">S’inscrire</a></div>
                        </x-card>
                    @endforeach
                </div>
                {{ $formations->links() }}
                <div class="btn-row"><a class="btn btn-line" href="{{ route('inscription-formation') }}">S’inscrire sans choisir de formation</a></div>
            @else
                <x-empty title="Aucune formation ouverte pour le moment">Les prochains programmes seront publiés ici. Écrivez-nous pour être prévenu.</x-empty>
            @endif
        </div>
    </section>
    <x-part :page="$page" name="themes" look="rows" tint />
    <x-split :page="$page" name="why" />
    <x-steps :title="$page->text('steps_title')" :steps="$page->list('steps')" :photo="$page->photoOf('steps_photo')" tint />
    <x-ending :page="$page" />
</div>
