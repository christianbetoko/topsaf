@php($images = is_array($produit->images) ? array_values(array_filter($produit->images)) : [])
<div>
    <x-page-head icon="bottle" :title="trim($produit->name)" :crumbs="['Produits' => route('produits')]" :lead="$produit->category ? trim($produit->category->name) : null" />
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
                    <p><strong style="color:var(--ink)">{{ $produit->stock > 0 ? 'En stock' : 'Rupture de stock' }}</strong></p>
                </div>
                @if ($produit->description)<div class="prose" style="margin-top:24px">{!! $produit->description !!}</div>@endif
                <div class="btn-row"><a class="btn" href="{{ route('contact') }}">Demander ce produit</a><x-share :title="trim($produit->name)" /></div>
                <x-health-note />
            </div>
        </div>
    </section>
    <x-call title="Où se procurer nos produits ?" text="Nos équipes vous renseignent dans l’adresse la plus proche de chez vous." />
</div>
