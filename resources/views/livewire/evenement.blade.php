@php($images = is_array($event->images) ? array_values(array_filter($event->images)) : [])
<div>
    <x-page-head icon="calendar" :title="$event->title" :crumbs="['Événements' => route('evenements')]" />
    <section class="section">
        <div class="wrap detail">
            <div class="detail-img">@if ($images)<img src="{{ asset('storage/' . $images[0]) }}" alt="{{ $event->title }}" fetchpriority="high">@else<x-picto name="calendar" />@endif</div>
            <div>
                <h2>À propos de cet événement</h2>
                @if ($event->description)<div class="prose" style="margin-top:22px">{!! $event->description !!}</div>@endif
                <div class="btn-row"><a class="btn" href="{{ route('evenements') }}">Tous les événements</a><x-share :title="$event->title" /></div>
            </div>
        </div>
    </section>
    @if (count($images) > 1)
        <section class="section section-tint">
            <div class="wrap">
                <h2 style="margin-bottom:32px">L’événement en images</h2>
                <div class="gallery">@foreach ($images as $image)<button type="button" data-zoom="{{ asset('storage/' . $image) }}" aria-label="Agrandir la photo {{ $loop->iteration }}"><img src="{{ asset('storage/' . $image) }}" alt="{{ $event->title }}, photo {{ $loop->iteration }}" loading="lazy"></button>@endforeach</div>
            </div>
        </section>
    @endif
    @if ($event->video_url)
        <section class="section"><div class="wrap narrow"><h2 style="margin-bottom:28px">L’événement en vidéo</h2><x-video :url="$event->video_url" :title="'Vidéo de ' . $event->title" /></div></section>
    @endif
    <x-call />
</div>
