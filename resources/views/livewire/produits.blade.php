<div>
    <x-page-head icon="bottle" title="Nos produits" lead="Compléments alimentaires, soins et hygiène de la gamme Fukang." />
    <section class="section">
        <div class="wrap">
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
    <x-call title="Où se procurer nos produits ?" text="Nos équipes vous renseignent sur la disponibilité et l’utilisation, dans l’adresse la plus proche de chez vous." />
</div>
