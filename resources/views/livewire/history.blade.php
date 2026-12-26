@php($page = \App\Support\Pages::get('history'))
<div>
    <x-page-head :page="$page" />
    <section class="section"><div class="wrap"><x-dates /></div></section>
    <section class="section section-tint">
        <div class="wrap split">
            <x-collage :big="$page->photoOf('story_photo')" :small="$page->photoOf('story_photo_2')" />
            <div>
                <h2>{{ $page->text('story_title') }}</h2>
                <div class="prose split-text">{{ $page->html('story_html') }}</div>
                @if ($enterprise?->historique)
                    <details class="more"><summary><span>Lire toute l’histoire</span></summary><div class="prose">{!! $enterprise->historique !!}</div></details>
                @endif
            </div>
        </div>
    </section>
    <x-part :page="$page" name="drivers" look="panel" />
    @if ($historyPhotos->isNotEmpty())
        <section class="section">
            <div class="wrap">
                <div class="section-head section-head-row"><h2>{{ $page->text('photos_title') }}</h2><a class="btn btn-line" href="{{ route('photos') }}"><x-picto name="photo" />Galerie photos</a></div>
                <div class="story">
                    @foreach ($historyPhotos as $photo)
                        <article class="reveal">
                            <div class="story-img"><img src="{{ asset('storage/' . $photo->image) }}" alt="{{ $photo->title }}" loading="lazy"></div>
                            <div><h3>{{ $photo->title }}</h3>@if ($photo->description)<p>{{ $photo->description }}</p>@endif</div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
    <x-ending :page="$page" />
</div>
