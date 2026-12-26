@php($page = \App\Support\Pages::get('evenements'))
@php($images = is_array($event->images) ? array_values(array_filter($event->images)) : [])
<div>
    <x-page-head :page="$page" :title="$event->title" :crumbs="[$page->title() => route('evenements')]" />
    <section class="section">
        <div class="wrap detail">
            <div class="detail-img">@if ($images)<img src="{{ asset('storage/' . $images[0]) }}" alt="{{ $event->title }}" fetchpriority="high">@else<x-picto name="calendar" />@endif</div>
            <div>
                <h2>{{ $page->text('detail_title') }}</h2>
                @if ($event->countdown())<p @class(['due', 'is-past' => $event->isPast()])>{{ $event->countdown() }}</p>@endif
                <x-facts :rows="['calendar' => $event->dateLabel(), 'pin' => $event->location]" />
                @if ($event->description)<div class="prose" style="margin-top:22px">{{ \App\Support\PageContent::prose($event->description) }}</div>@endif
                <div class="btn-row">@if ($event->startsOn() && ! $event->isPast())<x-whatsapp :message="'Bonjour, je souhaite participer à : ' . $event->title">Participer</x-whatsapp>@endif<a class="btn btn-line" href="{{ route('evenements') }}">Tous les événements</a><x-share :title="$event->title" /></div>
            </div>
        </div>
    </section>
    @if (count($images) > 1)
        <section class="section section-tint">
            <div class="wrap">
                <h2 style="margin-bottom:32px">{{ $page->text('photos_title') }}</h2>
                <div class="gallery">@foreach ($images as $image)<button type="button" data-zoom="{{ asset('storage/' . $image) }}" aria-label="Agrandir la photo {{ $loop->iteration }}"><img src="{{ asset('storage/' . $image) }}" alt="{{ $event->title }}, photo {{ $loop->iteration }}" loading="lazy"></button>@endforeach</div>
            </div>
        </section>
    @endif
    @if ($event->video_url)
        <section class="section"><div class="wrap narrow"><h2 style="margin-bottom:28px">{{ $page->text('video_title') }}</h2><x-video :url="$event->video_url" :title="'Vidéo de ' . $event->title" /></div></section>
    @endif
    <x-ending :page="$page" />
</div>
