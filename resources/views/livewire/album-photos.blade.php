@php($count = $album['photos']->count())
<div>
    <x-page-head :title="$album['title']" icon="photo" :crumbs="['Albums photos' => route('photos')]" :lead="collect([$album['description'], $album['date']?->translatedFormat('j F Y')])->filter()->implode(' ') ?: null" />
    <section class="section">
        <div class="wrap">
            <div class="mosaic" data-total="{{ $count }}">
                @foreach ($album['photos'] as $photo)
                    <button type="button" data-zoom="{{ asset('storage/' . $photo['image']) }}" data-caption="{{ $photo['title'] }}">
                        <img src="{{ asset('storage/' . $photo['image']) }}" alt="{{ $photo['title'] }}, photo {{ $loop->iteration }}" loading="lazy">
                        <span><x-picto name="search" />{{ $photo['title'] }}</span>
                    </button>
                @endforeach
            </div>
            <div class="btn-row"><a class="btn" href="{{ route('photos') }}"><x-picto name="photo" />Tous les albums</a><x-share :title="$album['title']" /></div>
        </div>
    </section>
    <x-call />
</div>
