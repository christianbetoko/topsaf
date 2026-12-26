@php($page = \App\Support\Pages::get('evenements'))
<div>
    <x-page-head :page="$page" />
    <section class="section">
        <div class="wrap">
            @if ($page->text('list_title'))<div class="section-head"><h2>{{ $page->text('list_title') }}</h2>@if ($page->text('list_text'))<p class="lead">{{ $page->text('list_text') }}</p>@endif</div>@endif
            @if ($events->count())
                <div class="grid">
                    @foreach ($events as $event)
                        @php($photos = is_array($event->images) ? count($event->images) : 0)
                        <x-card :title="$event->title" :url="route('evenement', $event->slug)" :image="$event->images[0] ?? null" icon="calendar" :tag="$event->video_url ? 'Vidéo' : ($photos > 1 ? $photos . ' photos' : null)" wire:key="event-{{ $event->id }}">
                            @if ($event->description)<p>{{ \Illuminate\Support\Str::limit(html_entity_decode(strip_tags($event->description)), 150) }}</p>@endif
                        </x-card>
                    @endforeach
                </div>
                {{ $events->links() }}
            @else
                <x-empty title="Aucun événement publié">Les prochains retours en images seront publiés ici.</x-empty>
            @endif
        </div>
    </section>
    <x-album-row :title="$page->text('albums_title')" />
    <x-ending :page="$page" />
</div>
