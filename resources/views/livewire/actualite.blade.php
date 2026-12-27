@php($page = \App\Support\Pages::get('actualites'))
@php($images = array_values(array_filter((array) $article->images)))
<div>
    <x-page-head :page="$page" :title="$article->title" :crumbs="[$page->title() => route('actualites')]" />
    <article class="section">
        <div class="wrap article">
            <p class="article-meta">
                <span><x-picto name="calendar" /><time datetime="{{ $article->published_at->toDateString() }}">{{ $article->dateLabel() }}</time></span>
                @if ($article->category)<a href="{{ route('actualites', ['categorie' => $article->category->slug]) }}"><x-picto name="tag" />{{ $article->category->name }}</a>@endif
            </p>
            @if ($article->excerpt)<p class="lead">{{ $article->excerpt }}</p>@endif
            @if ($article->image)<img class="article-photo" src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" fetchpriority="high">@endif
            @if ($article->content)<div class="prose">{{ \App\Support\PageContent::prose($article->content) }}</div>@endif
            @if ($article->video_url)<div class="article-video"><x-video :url="$article->video_url" :title="'Vidéo de ' . $article->title" /></div>@endif
            <div class="btn-row"><x-share :title="$article->title" /><a class="btn btn-line" href="{{ route('actualites') }}">Toutes les actualités</a></div>
        </div>
    </article>
    @if ($images)
        <section class="section section-tint">
            <div class="wrap">
                <h2 style="margin-bottom:32px">{{ $page->text('photos_title') }}</h2>
                <div class="gallery">@foreach ($images as $image)<button type="button" data-zoom="{{ asset('storage/' . $image) }}" aria-label="Agrandir la photo {{ $loop->iteration }}"><img src="{{ asset('storage/' . $image) }}" alt="{{ $article->title }}, photo {{ $loop->iteration }}" loading="lazy"></button>@endforeach</div>
            </div>
        </section>
    @endif
    @if ($related->isNotEmpty())
        <section class="section">
            <div class="wrap">
                <h2 style="margin-bottom:32px">{{ $page->text('related_title') }}</h2>
                <div class="grid">@foreach ($related as $other)<x-article-card :article="$other" level="h3" />@endforeach</div>
            </div>
        </section>
    @endif
    <x-ending :page="$page" />
</div>
