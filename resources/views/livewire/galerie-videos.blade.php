@php($page = \App\Support\Pages::get('videos'))
<div>
    <x-page-head :page="$page" />
    <section class="section">
        <div class="wrap">
            @if ($page->text('list_title'))<div class="section-head"><h2>{{ $page->text('list_title') }}</h2>@if ($page->text('list_text'))<p class="lead">{{ $page->text('list_text') }}</p>@endif</div>@endif
            @if ($videos->isNotEmpty())
                <div class="grid grid-video">
                    @foreach ($videos as $video)
                        <article class="clip">
                            @if ($video['id'])
                                {{-- La vidéo n'est chargée qu'au clic --}}
                                <button type="button" class="video" data-video="{{ $video['id'] }}" data-title="{{ $video['title'] }}">
                                    <img src="https://i.ytimg.com/vi/{{ $video['id'] }}/hqdefault.jpg" alt="" loading="lazy">
                                    <span class="play"><x-picto name="play" /></span><span class="sr-only">Lire la vidéo : {{ $video['title'] }}</span>
                                </button>
                            @else
                                <x-video :url="$video['url']" :title="$video['title']" />
                            @endif
                            <h2>{{ $video['title'] }}</h2><p>{{ $video['album'] }}</p>
                        </article>
                    @endforeach
                </div>
            @else
                <x-empty title="Aucune vidéo publiée">Les vidéos de nos conférences apparaîtront ici.</x-empty>
            @endif
        </div>
    </section>
    <x-ending :page="$page" />
</div>
