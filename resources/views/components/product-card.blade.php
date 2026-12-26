@props(['product', 'level' => 'h2'])
<x-card pack :level="$level" :title="trim($product->name)" :url="route('produit', $product->slug)" :image="$product->images[0] ?? null" :tag="$product->stock === null || $product->stock > 0 ? null : 'Indisponible'">
    @if ($product->category)<p class="muted">{{ trim($product->category->name) }}</p>@endif
    @if (filled($product->price))<p class="price">{{ $product->priceLabel() }}</p>@endif
</x-card>
