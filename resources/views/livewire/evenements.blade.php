@php($page = \App\Support\Pages::get('evenements'))
<div>
    <x-page-head :page="$page" />
    @if ($coming->isNotEmpty())
        <section class="section section-tint">
            <div class="wrap">
                <div class="section-head"><h2>Prochains événements</h2></div>
                <div class="grid">
                    @foreach ($coming as $event)<x-activity-card :item="$event" route="evenement" icon="calendar" :image="$event->images[0] ?? null" level="h3" wire:key="coming-{{ $event->id }}" />@endforeach
                </div>
            </div>
        </section>
    @endif
    @if ($events->total() || $coming->isEmpty())
    <section class="section">
        <div class="wrap">
            @if ($page->text('list_title'))<div class="section-head"><h2>{{ $page->text('list_title') }}</h2>@if ($page->text('list_text'))<p class="lead">{{ $page->text('list_text') }}</p>@endif</div>@endif
            @if ($events->count())
                <div class="grid">
                    @foreach ($events as $event)<x-activity-card :item="$event" route="evenement" icon="calendar" :image="$event->images[0] ?? null" wire:key="event-{{ $event->id }}" />@endforeach
                </div>
                {{ $events->links() }}
            @else
                <x-empty title="Aucun événement publié">Les prochains retours en images seront publiés ici.</x-empty>
            @endif
        </div>
    </section>
    @endif
    <x-album-row :title="$page->text('albums_title')" />
    <x-ending :page="$page" />
</div>
