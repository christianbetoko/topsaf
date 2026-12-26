@php($page = \App\Support\Pages::get('produits'))
@php($images = is_array($produit->images) ? array_values(array_filter($produit->images)) : [])
<div>
    <x-page-head :page="$page" :title="trim($produit->name)" :crumbs="[$page->title() => route('produits')]" :lead="$produit->category ? trim($produit->category->name) : null" />
    <section class="section">
        <div class="wrap detail">
            <div class="detail-side">
                @if ($images)
                    <button type="button" class="detail-img detail-pack" data-zoom="{{ asset('storage/' . $images[0]) }}" aria-label="Agrandir la photo"><img src="{{ asset('storage/' . $images[0]) }}" alt="{{ trim($produit->name) }}" fetchpriority="high"></button>
                    @if (count($images) > 1)
                        <div class="thumbs">@foreach (array_slice($images, 1) as $image)<button type="button" data-zoom="{{ asset('storage/' . $image) }}" aria-label="Agrandir la photo {{ $loop->iteration + 1 }}"><img src="{{ asset('storage/' . $image) }}" alt="{{ trim($produit->name) }}" loading="lazy"></button>@endforeach</div>
                    @endif
                @else
                    <div class="detail-img"><x-picto name="leaf" /></div>
                @endif
            </div>
            <div>
                <div class="detail-side" style="position:static">
                    @if (filled($produit->price))<p class="price">{{ $produit->priceLabel() }}</p>@endif
                    @if ($produit->stock !== null)<p><strong style="color:var(--ink)">{{ $produit->stock > 0 ? 'En stock' : 'Rupture de stock' }}</strong></p>@endif
                </div>
                @if ($produit->description)<div class="prose" style="margin-top:24px">{{ \App\Support\PageContent::prose($produit->description) }}</div>@endif
                <div class="btn-row"><x-whatsapp :message="'Bonjour, je souhaite commander : ' . trim($produit->name)">Commander sur WhatsApp</x-whatsapp><a class="btn btn-line" href="{{ route('contact') }}">Demander ce produit</a><x-share :title="trim($produit->name)" /></div>
                <x-health-note />
            </div>
        </div>
    </section>
    @if ($related->isNotEmpty() && $page->text('related_title'))
        <section class="section section-tint"><div class="wrap"><div class="section-head section-head-row"><h2>{{ $page->text('related_title') }}</h2><a class="btn btn-line" href="{{ route('produits') }}">Tout le catalogue</a></div>
            <div class="grid grid-4">@foreach ($related as $product)<x-product-card :product="$product" level="h3" />@endforeach</div></div></section>
    @endif
    <x-part :page="$page" name="guide" look="panel" />
    <x-ending :page="$page" />
</div>
