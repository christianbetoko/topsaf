@php($page = \App\Support\Pages::get('conferences'))
<div>
    <x-page-head :page="$page" />
    <section class="section">
        <div class="wrap">
            @if ($page->text('list_title'))<div class="section-head"><h2>{{ $page->text('list_title') }}</h2>@if ($page->text('list_text'))<p class="lead">{{ $page->text('list_text') }}</p>@endif</div>@endif
            @if ($conferences->count())
                <div class="grid">
                    @foreach ($conferences as $conference)
                        <x-activity-card :item="$conference" route="conference" icon="mic" :image="$conference->image" wire:key="conference-{{ $conference->id }}">
                            <div class="btn-row"><a class="btn" href="{{ route('inscription-conference', $conference->slug) }}">S’inscrire</a></div>
                        </x-activity-card>
                    @endforeach
                </div>
            @else
                <x-empty title="Aucune conférence programmée">Les prochaines dates seront publiées ici. En attendant, revivez nos <a href="{{ route('evenements') }}">derniers événements</a>.</x-empty>
            @endif
        </div>
    </section>
    @if ($past->total())
        <section class="section section-tight">
            <div class="wrap">
                <div class="section-head"><h2>Conférences passées</h2></div>
                <div class="grid">
                    @foreach ($past as $conference)<x-activity-card :item="$conference" route="conference" icon="mic" :image="$conference->image" level="h3" wire:key="past-{{ $conference->id }}" />@endforeach
                </div>
                {{ $past->links() }}
            </div>
        </section>
    @endif
    <x-split :page="$page" name="about" flip tint />
    <x-part :page="$page" name="day" look="panel" />
    <x-album-row :title="$page->text('albums_title')" />
    <x-ending :page="$page" />
</div>
