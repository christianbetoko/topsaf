@php
    $images = is_array($produit->images)
        ? array_values(array_filter($produit->images, fn ($image) => is_string($image) && trim($image) !== ''))
        : [];
    $primaryImage = $images[0] ?? null;
    $descriptionText = trim(preg_replace('/\s+/', ' ', strip_tags($produit->description ?? '')));
@endphp

@section('title', $produit->name . ' | TOP SANTÉ FUKANG')

@section('meta_tags')
    <meta property="og:title" content="{{ $produit->name }}">
    <meta property="og:description" content="{{ \Illuminate\Support\Str::limit($descriptionText, 160) }}">
    @if ($primaryImage)
        <meta property="og:image" content="{{ asset('storage/' . $primaryImage) }}">
        <meta name="twitter:image" content="{{ asset('storage/' . $primaryImage) }}">
    @endif
    <meta property="og:type" content="product">
    <meta name="twitter:title" content="{{ $produit->name }}">
    <meta name="twitter:description" content="{{ \Illuminate\Support\Str::limit($descriptionText, 160) }}">
    <meta name="twitter:card" content="summary_large_image">
@endsection

<div class="product-detail-page">
    <style>
        .product-detail-page {
            --product-detail-ink: #173b46;
            --product-detail-teal: #087c78;
            --product-detail-mint: #eaf6f3;
            --product-detail-muted: #63777c;
        }

        .product-detail-page .breadcrumbs {
            position: relative;
            overflow: hidden;
            padding: 66px 0;
            background-image: linear-gradient(110deg, rgba(18, 59, 69, .97), rgba(8, 124, 120, .84)), url('{{ asset('assets/img/footer-bg.jpg') }}') !important;
            background-position: center;
            background-size: cover;
        }

        .product-detail-page .breadcrumbs-content h2 {
            max-width: 800px;
            margin: 0 0 10px;
            color: #fff;
            font-size: clamp(32px, 4vw, 46px);
            line-height: 1.15;
            overflow-wrap: anywhere;
        }

        .product-detail-page .breadcrumbs-content h2::before {
            background: #d2a85a;
        }

        .product-detail-page .product-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 14px;
            color: #cfe9df;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .product-detail-page .breadcrumbs-menu {
            padding-top: 40px;
        }

        .product-detail-page .breadcrumbs-menu li.active a {
            overflow-wrap: anywhere;
        }

        .product-detail-page .product-detail-section {
            position: relative;
            overflow: hidden;
            padding: 64px 0 84px;
            background: #f5f9f8;
        }

        .product-detail-page .product-detail-section::before {
            position: absolute;
            top: -225px;
            right: -155px;
            width: 460px;
            height: 460px;
            border: 1px solid rgba(8, 124, 120, .1);
            border-radius: 50%;
            content: "";
            pointer-events: none;
        }

        .product-detail-page .product-main,
        .product-detail-page .product-sidebar {
            position: relative;
            z-index: 1;
        }

        .product-detail-page .product-card,
        .product-detail-page .product-info-card,
        .product-detail-page .product-gallery-card {
            overflow: hidden;
            border: 1px solid #e5eeeb;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 14px 36px rgba(23, 59, 70, .07);
        }

        .product-detail-page .product-main-visual {
            display: flex;
            min-height: 320px;
            align-items: center;
            justify-content: center;
            aspect-ratio: 4 / 3;
            overflow: hidden;
            padding: 24px;
            background: radial-gradient(circle at 75% 25%, rgba(255, 255, 255, .9), transparent 32%), linear-gradient(145deg, #eef6f3, #dcece7);
        }

        .product-detail-page .product-main-visual img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
            object-position: center;
            transition: transform .35s ease;
        }

        .product-detail-page .product-main-visual:hover img {
            transform: scale(1.025);
        }

        .product-detail-page .product-image-placeholder {
            color: var(--product-detail-teal);
            font-size: 70px;
        }

        .product-detail-page .product-content {
            padding: clamp(24px, 4vw, 38px);
        }

        .product-detail-page .product-category {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 14px;
            padding: 8px 12px;
            border: 1px solid rgba(8, 124, 120, .16);
            border-radius: 24px;
            background: var(--product-detail-mint);
            color: var(--product-detail-teal);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .5px;
        }

        .product-detail-page .product-content h1 {
            margin: 0 0 20px;
            color: var(--product-detail-ink);
            font-size: clamp(27px, 3.2vw, 36px);
            font-weight: 700;
            line-height: 1.25;
            overflow-wrap: anywhere;
        }

        .product-detail-page .product-description {
            color: #4e6267;
            font-size: 15px;
            line-height: 1.85;
            overflow-wrap: anywhere;
        }

        .product-detail-page .product-description > :last-child {
            margin-bottom: 0;
        }

        .product-detail-page .product-description img {
            max-width: 100%;
            height: auto;
        }

        .product-detail-page .product-content-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid #edf2f0;
        }

        .product-detail-page .product-action {
            display: inline-flex;
            min-height: 43px;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 15px;
            border: 1px solid var(--product-detail-teal);
            border-radius: 7px;
            background: #fff;
            color: var(--product-detail-teal);
            cursor: pointer;
            font: inherit;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: color .2s ease, background .2s ease;
        }

        .product-detail-page .product-action:hover,
        .product-detail-page .product-action:focus-visible {
            background: var(--product-detail-mint);
            color: var(--product-detail-ink);
            text-decoration: none;
        }

        .product-detail-page .product-info-card {
            position: sticky;
            top: 24px;
            padding: 26px;
        }

        .product-detail-page .product-info-icon {
            display: flex;
            width: 52px;
            height: 52px;
            align-items: center;
            justify-content: center;
            margin-bottom: 18px;
            border-radius: 13px;
            background: var(--product-detail-mint);
            color: var(--product-detail-teal);
            font-size: 22px;
        }

        .product-detail-page .product-info-card h2 {
            margin: 0 0 20px;
            color: var(--product-detail-ink);
            font-size: 21px;
            font-weight: 700;
        }

        .product-detail-page .product-price {
            margin: 0 0 21px;
            color: var(--product-detail-teal);
            font-size: 27px;
            font-weight: 700;
            line-height: 1.2;
        }

        .product-detail-page .product-price small {
            font-size: 15px;
            font-weight: 700;
        }

        .product-detail-page .product-facts {
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .product-detail-page .product-facts li {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            padding: 14px 0;
            border-top: 1px solid #edf2f0;
            color: #40575d;
            font-size: 14px;
            line-height: 1.55;
            overflow-wrap: anywhere;
        }

        .product-detail-page .product-facts li i {
            width: 17px;
            padding-top: 2px;
            color: var(--product-detail-teal);
            text-align: center;
        }

        .product-detail-page .product-stock {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #34754d;
            font-weight: 700;
        }

        .product-detail-page .product-stock.is-unavailable {
            color: #9b4545;
        }

        .product-detail-page .product-catalog-link {
            display: flex;
            min-height: 44px;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 20px;
            padding: 10px 14px;
            border-radius: 7px;
            background: var(--product-detail-teal);
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            text-align: center;
            transition: background .2s ease;
        }

        .product-detail-page .product-catalog-link:hover,
        .product-detail-page .product-catalog-link:focus-visible {
            background: var(--product-detail-ink);
            color: #fff;
            text-decoration: none;
        }

        .product-detail-page .product-gallery-card {
            margin-top: 24px;
            padding: 24px;
        }

        .product-detail-page .product-gallery-heading {
            margin-bottom: 18px;
        }

        .product-detail-page .product-gallery-heading h2 {
            margin: 0 0 5px;
            color: var(--product-detail-ink);
            font-size: 20px;
            font-weight: 700;
        }

        .product-detail-page .product-gallery-heading p {
            margin: 0;
            color: var(--product-detail-muted);
            font-size: 13px;
        }

        .product-detail-page .product-gallery-item {
            display: flex;
            align-items: center;
            justify-content: center;
            aspect-ratio: 4 / 3;
            overflow: hidden;
            padding: 12px;
            border: 1px solid #e7efec;
            border-radius: 10px;
            background: #f7faf9;
        }

        .product-detail-page .product-gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            transition: transform .25s ease;
        }

        .product-detail-page .product-gallery-item:hover img {
            transform: scale(1.04);
        }

        @media (max-width: 767px) {
            .product-detail-page .breadcrumbs {
                padding: 50px 0;
            }

            .product-detail-page .breadcrumbs-menu {
                float: none;
                padding-top: 22px;
                text-align: left;
            }

            .product-detail-page .product-detail-section {
                padding: 42px 0 58px;
            }

            .product-detail-page .product-main-visual {
                min-height: 240px;
                padding: 16px;
            }

            .product-detail-page .product-sidebar {
                margin-top: 22px;
            }

            .product-detail-page .product-info-card {
                position: static;
            }

            .product-detail-page .product-gallery-card {
                padding: 18px;
            }
        }
    </style>

    <div class="breadcrumbs site-breadcrumbs">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 col-md-7 col-12">
                    <div class="breadcrumbs-content">
                        <span class="product-eyebrow"><i class="fa fa-leaf" aria-hidden="true"></i> Produit Top Santé Fukang</span>
                        <h2>{{ $produit->name }}</h2>
                    </div>
                </div>
                <div class="col-lg-4 col-md-5 col-12">
                    <div class="breadcrumbs-menu">
                        <ul>
                            <li><a href="{{ route('home') }}">Accueil</a><i class="fa fa-angle-double-right" aria-hidden="true"></i></li>
                            <li><a href="{{ route('produits') }}">Produits</a><i class="fa fa-angle-double-right" aria-hidden="true"></i></li>
                            <li class="active"><a href="{{ route('produit', $produit->slug) }}">{{ $produit->name }}</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="product-detail-section">
        <div class="container">
            <div class="row">
                <main class="col-lg-8 col-12 product-main">
                    <article class="product-card">
                        <a
                            class="product-main-visual {{ $primaryImage ? '' : 'product-image-placeholder' }}"
                            @if ($primaryImage)
                                href="{{ asset('storage/' . $primaryImage) }}"
                                data-fancybox="product-gallery"
                                aria-label="Agrandir l’image de {{ $produit->name }}"
                            @endif>
                            @if ($primaryImage)
                                <img src="{{ asset('storage/' . $primaryImage) }}" alt="{{ $produit->name }}" fetchpriority="high">
                            @else
                                <i class="fa fa-leaf" aria-hidden="true"></i>
                            @endif
                        </a>

                        <div class="product-content">
                            @if ($produit->category)
                                <span class="product-category"><i class="fa fa-tag" aria-hidden="true"></i>{{ $produit->category->name }}</span>
                            @endif
                            <h1>{{ $produit->name }}</h1>

                            @if ($produit->description)
                                <div class="product-description">
                                    {!! $produit->description !!}
                                </div>
                            @endif

                            <div class="product-content-actions">
                                <button
                                    type="button"
                                    class="product-action js-product-share"
                                    data-title="{{ $produit->name }}"
                                    data-url="{{ url()->current() }}">
                                    <i class="fa fa-share-alt" aria-hidden="true"></i> Partager le produit
                                </button>
                                <a class="product-action" href="{{ route('produits') }}">
                                    <i class="fa fa-th-large" aria-hidden="true"></i> Retour aux produits
                                </a>
                            </div>
                        </div>
                    </article>

                    @if (count($images) > 1)
                        <section class="product-gallery-card" aria-labelledby="product-gallery-title">
                            <div class="product-gallery-heading">
                                <h2 id="product-gallery-title">Galerie du produit</h2>
                                <p>Découvrez les autres images de ce produit.</p>
                            </div>
                            <div class="row">
                                @foreach (array_slice($images, 1) as $image)
                                    <div class="col-md-6 col-12 mb-3" wire:key="product-image-{{ $loop->index }}">
                                        <a
                                            class="product-gallery-item"
                                            href="{{ asset('storage/' . $image) }}"
                                            data-fancybox="product-gallery"
                                            aria-label="Agrandir une image de {{ $produit->name }}">
                                            <img src="{{ asset('storage/' . $image) }}" alt="{{ $produit->name }}" loading="lazy">
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </section>
                    @endif
                </main>

                <aside class="col-lg-4 col-12 product-sidebar">
                    <div class="product-info-card">
                        <div class="product-info-icon"><i class="fa fa-info" aria-hidden="true"></i></div>
                        <h2>Informations produit</h2>

                        <p class="product-price">
                            {{ number_format((float) $produit->price, 2) }}
                            <small>{{ $produit->devise }}</small>
                        </p>

                        <ul class="product-facts">
                            @if ($produit->category)
                                <li><i class="fa fa-tag" aria-hidden="true"></i><span><strong>Catégorie</strong><br>{{ $produit->category->name }}</span></li>
                            @endif
                            <li>
                                <i class="fa fa-cubes" aria-hidden="true"></i>
                                <span>
                                    <strong>Disponibilité</strong><br>
                                    <span class="product-stock {{ $produit->stock > 0 ? '' : 'is-unavailable' }}">
                                        <i class="fa {{ $produit->stock > 0 ? 'fa-check-circle' : 'fa-times-circle' }}" aria-hidden="true"></i>
                                        {{ $produit->stock > 0 ? 'En stock' : 'Rupture de stock' }}
                                    </span>
                                </span>
                            </li>
                        </ul>

                        <a class="product-catalog-link" href="{{ route('produits') }}">
                            <i class="fa fa-shopping-bag" aria-hidden="true"></i> Découvrir nos produits
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</div>

<script>
    document.querySelectorAll('.js-product-share').forEach((button) => {
        button.addEventListener('click', async () => {
            const title = button.dataset.title;
            const url = button.dataset.url;

            if (navigator.share) {
                try {
                    await navigator.share({ title, url });
                } catch (error) {
                    if (error.name !== 'AbortError') {
                        console.error('Le partage a échoué.', error);
                    }
                }
                return;
            }

            try {
                await navigator.clipboard.writeText(url);
                button.innerHTML = '<i class="fa fa-check" aria-hidden="true"></i> Lien copié';
            } catch (error) {
                window.prompt('Copiez le lien du produit :', url);
            }
        });
    });
</script>
