<div>
    <x-page-head icon="cap" title="Formations" lead="Choisissez votre programme et inscrivez-vous en ligne." />
    <section class="section">
        <div class="wrap">
            @if ($formations->count())
                <div class="grid">
                    @foreach ($formations as $formation)
                        @php($dates = collect([$formation->start_date, $formation->end_date])->filter()->map(fn ($date) => \Carbon\Carbon::parse($date)->translatedFormat('j M Y'))->implode(' – '))
                        <x-card :title="$formation->title" :url="route('formation', $formation->slug)" :image="$formation->image" icon="cap" :tag="$dates ?: null" wire:key="formation-{{ $formation->id }}">
                            @if ($formation->description)<p>{{ \Illuminate\Support\Str::limit(strip_tags($formation->description), 130) }}</p>@endif
                            <x-facts :rows="['user' => $formation->instructor, 'clock' => $formation->duration, 'pin' => $formation->location, 'tag' => $formation->price]" />
                            <div class="btn-row"><a class="btn" href="{{ route('inscription-formation', $formation->slug) }}">S’inscrire</a></div>
                        </x-card>
                    @endforeach
                </div>
                {{ $formations->links() }}
            @else
                <x-empty title="Aucune formation ouverte pour le moment">Les prochains programmes seront publiés ici. Écrivez-nous pour être prévenu.</x-empty>
            @endif
        </div>
    </section>
    <x-call />
</div>
