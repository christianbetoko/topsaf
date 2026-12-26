<div>
    <x-page-head title="Notre histoire" lead="Les grandes étapes, de 2010 à aujourd’hui." icon="clock" />
    <section class="section">
        <div class="wrap">
            <x-dates />
            @if ($enterprise?->historique)
                <details class="more"><summary><span>Lire toute l’histoire</span></summary><div class="prose narrow">{!! $enterprise->historique !!}</div></details>
            @endif
        </div>
    </section>
    @if ($historyPhotos->isNotEmpty())
        <section class="section section-tint">
            <div class="wrap">
                <div class="section-head section-head-row"><div><h2>En images</h2></div><a class="btn btn-line" href="{{ route('photos') }}"><x-picto name="photo" />Galerie photos</a></div>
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
    <x-call title="Écrivez la suite avec nous" />
</div>
