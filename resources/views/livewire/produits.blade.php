<div class="products-page">
    <style>
        .products-page {
            --products-ink: #173b46;
            --products-teal: #087c78;
            --products-mint: #eaf6f3;
            --products-muted: #63777c;
        }

        .products-page .breadcrumbs {
            position: relative;
            overflow: hidden;
            padding: 68px 0;
            background-image: linear-gradient(110deg, rgba(18, 59, 69, .96), rgba(8, 124, 120, .82)), url('{{ asset('assets/img/footer-bg.jpg') }}') !important;
            background-position: center;
            background-size: cover;
        }

        .products-page .breadcrumbs-content h2 {
            margin: 0 0 10px;
            color: #fff;
            font-size: clamp(32px, 4vw, 46px);
        }

        .products-page .breadcrumbs-content h2::before {
            background: #d2a85a;
        }

        .products-page .breadcrumbs-content p {
            margin: 0;
            color: rgba(255, 255, 255, .82);
            font-size: 16px;
        }

        .products-page .breadcrumbs-menu {
            padding-top: 40px;
        }

        .products-page .products-section {
            position: relative;
            overflow: hidden;
            padding: 76px 0 88px;
            background: #f5f9f8;
        }

        .products-page .products-section::before {
            position: absolute;
            top: -220px;
            right: -155px;
            width: 460px;
            height: 460px;
            border: 1px solid rgba(8, 124, 120, .1);
            border-radius: 50%;
            content: "";
            pointer-events: none;
        }

        .products-page .products-section > .container {
            position: relative;
            z-index: 1;
        }

        .products-page .products-heading {
            max-width: 720px;
            margin: 0 auto 34px;
            text-align: center;
        }

        .products-page .products-kicker {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 14px;
            padding: 8px 13px;
            border: 1px solid rgba(8, 124, 120, .16);
            border-radius: 30px;
            background: var(--products-mint);
            color: var(--products-teal);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.4px;
            text-transform: uppercase;
        }

        .products-page .products-heading h1 {
            margin: 0 0 12px;
            color: var(--products-ink);
            font-size: clamp(30px, 3.8vw, 42px);
            font-weight: 700;
        }

        .products-page .products-heading p {
            margin: 0;
            color: var(--products-muted);
            font-size: 16px;
            line-height: 1.8;
        }

        .products-page .products-categories {
            margin-bottom: 38px;
            padding: 25px;
            border: 1px solid #e1ece8;
            border-radius: 16px;
            background: rgba(255, 255, 255, .82);
            box-shadow: 0 12px 30px rgba(23, 59, 70, .05);
        }

        .products-page .products-categories-heading {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 19px;
        }

        .products-page .products-categories-heading h2 {
            margin: 0 0 5px;
            color: var(--products-ink);
            font-size: 21px;
            font-weight: 700;
        }

        .products-page .products-categories-heading p {
            margin: 0;
            color: var(--products-muted);
            font-size: 13px;
            line-height: 1.6;
        }

        .products-page .products-categories-label {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 7px;
            color: var(--products-teal);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        .products-page .products-filter-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(175px, 1fr));
            gap: 10px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .products-page .products-filter {
            display: flex;
            width: 100%;
            min-height: 58px;
            align-items: center;
            gap: 11px;
            padding: 10px 13px;
            border: 1px solid #e3ece9;
            border-radius: 10px;
            background: #fff;
            color: var(--products-ink);
            cursor: pointer;
            font: inherit;
            text-align: left;
            transition: border-color .2s ease, background .2s ease, box-shadow .2s ease, transform .2s ease;
        }

        .products-page .products-filter:hover,
        .products-page .products-filter:focus-visible {
            transform: translateY(-2px);
            border-color: rgba(8, 124, 120, .55);
            box-shadow: 0 7px 16px rgba(23, 59, 70, .08);
            outline: none;
        }

        .products-page .products-filter.active {
            border-color: var(--products-teal);
            background: var(--products-teal);
            box-shadow: 0 7px 16px rgba(8, 124, 120, .16);
            color: #fff;
        }

        .products-page .products-filter-icon {
            display: inline-flex;
            width: 36px;
            height: 36px;
            flex: 0 0 36px;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            background: var(--products-mint);
            color: var(--products-teal);
            font-size: 14px;
            transition: background .2s ease, color .2s ease;
        }

        .products-page .products-filter.active .products-filter-icon {
            background: rgba(255, 255, 255, .18);
            color: #fff;
        }

        .products-page .products-filter-name {
            flex: 1;
            font-size: 13px;
            font-weight: 700;
            line-height: 1.35;
            overflow-wrap: anywhere;
        }

        .products-page .products-filter-arrow {
            color: #96aaa5;
            font-size: 11px;
            transition: transform .2s ease, color .2s ease;
        }

        .products-page .products-filter.active .products-filter-arrow {
            transform: translateX(2px);
            color: rgba(255, 255, 255, .85);
        }

        .products-page .products-filter:disabled {
            cursor: wait;
            opacity: .7;
        }

        .products-page .products-grid > [class*="col-"] {
            margin-bottom: 24px;
        }

        .products-page .product-card {
            display: flex;
            height: 100%;
            flex-direction: column;
            overflow: hidden;
            border: 1px solid #e5eeeb;
            border-radius: 15px;
            background: #fff;
            box-shadow: 0 14px 36px rgba(23, 59, 70, .07);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .products-page .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 42px rgba(23, 59, 70, .13);
        }

        .products-page .product-visual {
            position: relative;
            overflow: hidden;
            aspect-ratio: 4 / 3;
            background: #e6f0ed;
        }

        .products-page .product-visual img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            transition: transform .35s ease;
        }

        .products-page .product-card:hover .product-visual img {
            transform: scale(1.035);
        }

        .products-page .product-visual-placeholder {
            display: flex;
            align-items: center;
            justify-content: center;
            background: radial-gradient(circle at 75% 25%, rgba(255, 255, 255, .4), transparent 28%), linear-gradient(145deg, #e6f0ed, #c9e0d8);
            color: var(--products-teal);
        }

        .products-page .product-visual-placeholder i {
            font-size: 48px;
        }

        .products-page .product-stock {
            position: absolute;
            top: 13px;
            left: 13px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 10px;
            border-radius: 20px;
            background: rgba(255, 255, 255, .95);
            color: #34754d;
            font-size: 11px;
            font-weight: 700;
        }

        .products-page .product-stock.is-unavailable {
            color: #9b4545;
        }

        .products-page .product-content {
            display: flex;
            flex: 1;
            flex-direction: column;
            padding: 22px;
        }

        .products-page .product-category {
            margin-bottom: 9px;
            color: var(--products-teal);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .8px;
            text-transform: uppercase;
        }

        .products-page .product-title {
            margin: 0 0 10px;
            font-size: 20px;
            font-weight: 700;
            line-height: 1.35;
            overflow-wrap: anywhere;
        }

        .products-page .product-title a {
            color: var(--products-ink);
            transition: color .2s ease;
        }

        .products-page .product-title a:hover {
            color: var(--products-teal);
            text-decoration: none;
        }

        .products-page .product-price {
            margin: 0 0 18px;
            color: var(--products-teal);
            font-size: 18px;
            font-weight: 700;
        }

        .products-page .product-actions {
            display: flex;
            gap: 9px;
            margin-top: auto;
        }

        .products-page .product-action {
            display: inline-flex;
            min-height: 42px;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 9px 12px;
            border: 1px solid var(--products-teal);
            border-radius: 6px;
            background: #fff;
            color: var(--products-teal);
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            transition: color .2s ease, background .2s ease;
        }

        .products-page .product-action:hover,
        .products-page .product-action:focus-visible {
            background: var(--products-mint);
            color: var(--products-ink);
            text-decoration: none;
        }

        .products-page .product-action-primary {
            flex: 1;
            background: var(--products-teal);
            color: #fff;
        }

        .products-page .product-action-primary:hover,
        .products-page .product-action-primary:focus-visible {
            background: var(--products-ink);
            color: #fff;
        }

        .products-page .products-empty {
            padding: 48px 24px;
            border: 1px dashed #cbded8;
            border-radius: 15px;
            background: rgba(255, 255, 255, .78);
            color: var(--products-muted);
            text-align: center;
        }

        .products-page .products-empty i {
            display: block;
            margin-bottom: 12px;
            color: var(--products-teal);
            font-size: 36px;
        }

        .products-page .products-empty h2 {
            margin: 0 0 8px;
            color: var(--products-ink);
            font-size: 22px;
        }

        @media (max-width: 767px) {
            .products-page .breadcrumbs {
                padding: 50px 0;
            }

            .products-page .breadcrumbs-menu {
                float: none;
                padding-top: 22px;
                text-align: left;
            }

            .products-page .products-section {
                padding: 56px 0 66px;
            }

            .products-page .products-categories {
                margin-bottom: 28px;
                padding: 19px;
            }

            .products-page .products-categories-heading {
                align-items: flex-start;
                margin-bottom: 15px;
            }

            .products-page .products-categories-heading h2 {
                font-size: 19px;
            }

            .products-page .products-filter-list {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 8px;
            }

            .products-page .products-filter {
                min-height: 54px;
                gap: 8px;
                padding: 8px;
            }

            .products-page .products-filter-icon {
                width: 31px;
                height: 31px;
                flex-basis: 31px;
            }

            .products-page .products-filter-name {
                font-size: 12px;
            }

            .products-page .products-filter-arrow {
                display: none;
            }

            .products-page .product-content {
                padding: 19px;
            }
        }
    </style>

    <div class="breadcrumbs site-breadcrumbs">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 col-md-7 col-12">
                    <div class="breadcrumbs-content">
                        <h2>Nos produits</h2>
                        <p>Découvrez notre sélection dédiée au bien-être et à la santé.</p>
                    </div>
                </div>
                <div class="col-lg-5 col-md-5 col-12">
                    <div class="breadcrumbs-menu">
                        <ul>
                            <li><a href="{{ route('home') }}">Accueil</a><i class="fa fa-angle-double-right" aria-hidden="true"></i></li>
                            <li class="active"><a href="{{ route('produits') }}">Nos produits</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="products-section">
        <div class="container">
            <div class="products-heading">
                <span class="products-kicker"><i class="fa fa-leaf" aria-hidden="true"></i> Notre sélection</span>
                <h1>Des produits pour votre bien-être</h1>
                <p>Parcourez notre sélection et choisissez une catégorie pour trouver le produit qui vous convient.</p>
            </div>

            <div class="products-categories">
                <div class="products-categories-heading">
                    <div>
                        <span class="products-categories-label"><i class="fa fa-sliders" aria-hidden="true"></i> Explorer le catalogue</span>
                        <h2>Choisir une catégorie</h2>
                        <p>Filtrez la sélection pour trouver rapidement le produit souhaité.</p>
                    </div>
                </div>

                <nav aria-label="Filtrer les produits par catégorie">
                    <ul class="products-filter-list">
                        <li>
                            <button
                                type="button"
                                wire:click="setCategory('*')"
                                wire:loading.attr="disabled"
                                wire:target="setCategory"
                                class="products-filter {{ $activeCategory === '*' ? 'active' : '' }}"
                                aria-pressed="{{ $activeCategory === '*' ? 'true' : 'false' }}">
                                <span class="products-filter-icon"><i class="fa fa-th-large" aria-hidden="true"></i></span>
                                <span class="products-filter-name">Tous les produits</span>
                                <i class="fa fa-angle-right products-filter-arrow" aria-hidden="true"></i>
                            </button>
                        </li>
                        @foreach ($categories as $category)
                            <li wire:key="product-category-{{ $category->id }}">
                                <button
                                    type="button"
                                    wire:click="setCategory('{{ $category->slug }}')"
                                    wire:loading.attr="disabled"
                                    wire:target="setCategory"
                                    class="products-filter {{ $activeCategory === $category->slug ? 'active' : '' }}"
                                    aria-pressed="{{ $activeCategory === $category->slug ? 'true' : 'false' }}">
                                    <span class="products-filter-icon"><i class="fa fa-tag" aria-hidden="true"></i></span>
                                    <span class="products-filter-name">{{ $category->name }}</span>
                                    <i class="fa fa-angle-right products-filter-arrow" aria-hidden="true"></i>
                                </button>
                            </li>
                        @endforeach
                    </ul>
                </nav>
            </div>

            @if ($products->count())
                <div class="row products-grid">
                    @foreach ($products as $product)
                        @php
                            $imagePath = is_array($product->images) ? ($product->images[0] ?? null) : null;
                        @endphp
                        <div class="col-lg-4 col-md-6 col-12" wire:key="product-{{ $product->id }}">
                            <article class="product-card">
                                <div class="product-visual {{ $imagePath ? '' : 'product-visual-placeholder' }}">
                                    @if ($imagePath)
                                        <img src="{{ asset('storage/' . $imagePath) }}" alt="{{ $product->name }}" loading="lazy">
                                    @else
                                        <i class="fa fa-leaf" aria-hidden="true"></i>
                                    @endif
                                    <span class="product-stock {{ $product->stock > 0 ? '' : 'is-unavailable' }}">
                                        <i class="fa {{ $product->stock > 0 ? 'fa-check-circle' : 'fa-times-circle' }}" aria-hidden="true"></i>
                                        {{ $product->stock > 0 ? 'En stock' : 'Indisponible' }}
                                    </span>
                                </div>

                                <div class="product-content">
                                    <span class="product-category">{{ $product->category->name ?? 'Sans catégorie' }}</span>
                                    <h2 class="product-title">
                                        <a href="{{ route('produit', ['slug' => $product->slug]) }}">{{ $product->name }}</a>
                                    </h2>
                                    @if ($product->price !== null && $product->price !== '')
                                        <p class="product-price">
                                            {{ number_format((float) $product->price, 2) }}
                                            {{ $product->devise }}
                                        </p>
                                    @endif

                                    <div class="product-actions">
                                        @if ($imagePath)
                                            <a
                                                class="product-action"
                                                href="{{ asset('storage/' . $imagePath) }}"
                                                data-fancybox="product-{{ $product->id }}"
                                                aria-label="Agrandir l’image de {{ $product->name }}">
                                                <i class="fa fa-search-plus" aria-hidden="true"></i>
                                            </a>
                                        @endif
                                        <a class="product-action product-action-primary" href="{{ route('produit', ['slug' => $product->slug]) }}">
                                            Découvrir <i class="fa fa-arrow-right" aria-hidden="true"></i>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="products-empty">
                    <i class="fa fa-shopping-basket" aria-hidden="true"></i>
                    <h2>Aucun produit trouvé</h2>
                    <p class="mb-0">Aucun produit n’est actuellement disponible dans cette catégorie.</p>
                </div>
            @endif
        </div>
    </section>
</div>
