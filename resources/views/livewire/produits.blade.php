@php($page = \App\Support\Pages::get('produits'))
<div>
    <x-page-head :page="$page" />
    <section class="section">
        <div class="wrap">
            @if ($page->text('list_title'))<div class="section-head"><h2>{{ $page->text('list_title') }}</h2>@if ($page->text('list_text'))<p class="lead">{{ $page->text('list_text') }}</p>@endif</div>@endif
            <div class="filters" role="group" aria-label="Filtrer par catégorie">
                <button type="button" wire:click="setCategory('*')" aria-pressed="{{ $activeCategory === '*' ? 'true' : 'false' }}">Tous les produits</button>
                @foreach ($categories as $category)
                    <button type="button" wire:key="category-{{ $category->id }}" wire:click="setCategory('{{ $category->slug }}')" aria-pressed="{{ $activeCategory === $category->slug ? 'true' : 'false' }}">{{ trim($category->name) }}</button>
                @endforeach
            </div>
            <div wire:loading.class="is-loading" wire:target="setCategory">
                @if ($products->count())
                    <div class="grid grid-4">
                        @foreach ($products as $product)<x-product-card :product="$product" wire:key="product-{{ $product->id }}" />@endforeach
                    </div>
                @else
                    <x-empty title="Aucun produit dans cette catégorie">Choisissez une autre catégorie ou demandez-nous conseil.</x-empty>
                @endif
            </div>
            <x-health-note style="margin-top:56px" />
        </div>
    </section>
    <x-part :page="$page" name="guide" look="panel" />
    <x-split :page="$page" name="natural" tint />
    <x-steps :title="$page->text('steps_title')" :steps="$page->list('steps')" :photo="$page->photoOf('steps_photo')" />
    <x-ending :page="$page" />
</div>
