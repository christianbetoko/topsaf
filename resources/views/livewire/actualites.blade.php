@php($page = \App\Support\Pages::get('actualites'))
<div>
    <x-page-head :page="$page" />
    <section class="section">
        <div class="wrap">
            @if ($page->text('list_title'))<div class="section-head"><h2>{{ $page->text('list_title') }}</h2>@if ($page->text('list_text'))<p class="lead">{{ $page->text('list_text') }}</p>@endif</div>@endif
            @if ($categories->isNotEmpty())
                <div class="filters" role="group" aria-label="Filtrer par catégorie">
                    <button type="button" wire:click="setCategory('')" aria-pressed="{{ $current === '' ? 'true' : 'false' }}">Toutes les actualités</button>
                    @foreach ($categories as $category)
                        <button type="button" wire:key="category-{{ $category->id }}" wire:click="setCategory('{{ $category->slug }}')" aria-pressed="{{ $current === $category->slug ? 'true' : 'false' }}">{{ $category->name }}</button>
                    @endforeach
                </div>
            @endif
            <div wire:loading.class="is-loading" wire:target="setCategory">
                @if ($articles->count())
                    <div @class(['grid', 'news-grid' => $articles->onFirstPage()])>
                        @foreach ($articles as $article)<x-article-card :article="$article" level="h3" wire:key="article-{{ $article->id }}" />@endforeach
                    </div>
                    {{ $articles->links() }}
                @elseif ($current !== '')
                    <x-empty title="Aucune actualité dans cette catégorie">Choisissez une autre catégorie.</x-empty>
                @else
                    <x-empty title="Aucune actualité publiée">Les prochaines nouvelles seront publiées ici.</x-empty>
                @endif
            </div>
        </div>
    </section>
    <x-ending :page="$page" />
</div>
