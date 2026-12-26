<div>
    <x-page-head icon="mic" title="Conférences et BBS" lead="Les prochaines dates du Big Business Show." />
    <section class="section">
        <div class="wrap">
            @if ($conferences->count())
                <div class="grid">
                    @foreach ($conferences as $conference)
                        <x-card :title="$conference->title" :url="route('conference', $conference->slug)" :image="$conference->image" icon="mic" :tag="$conference->_date ? \Carbon\Carbon::parse($conference->_date)->translatedFormat('j F Y') : null" wire:key="conference-{{ $conference->id }}">
                            @if ($conference->description)<p>{{ \Illuminate\Support\Str::limit(strip_tags($conference->description), 130) }}</p>@endif
                            <x-facts :rows="['pin' => $conference->location, 'tag' => $conference->price]" />
                            <div class="btn-row"><a class="btn" href="{{ route('inscription-conference', $conference->slug) }}">S’inscrire</a></div>
                        </x-card>
                    @endforeach
                </div>
                {{ $conferences->links() }}
            @else
                <x-empty title="Aucune conférence programmée">Les prochaines dates seront publiées ici. En attendant, revivez nos <a href="{{ route('evenements') }}">derniers événements</a>.</x-empty>
            @endif
        </div>
    </section>
    <x-call />
</div>
