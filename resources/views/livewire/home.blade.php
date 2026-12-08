<div class="home-page">
	<style>
		.home-page {
			--home-ink: #173b46;
			--home-teal: #087c78;
			--home-mint: #eaf6f3;
			--home-muted: #63777c;
		}

		.home-page .hero-area {
			height: auto;
			background: #eaf5f3;
		}

		.home-page .hero-slider .single-slider {
			display: flex;
			align-items: center;
			min-height: 620px;
			height: auto;
			padding: 90px 0;
			background-color: #173b46;
			background-position: center;
		}

		.home-page .hero-slider .single-slider::before {
			position: absolute;
			inset: 0;
			content: "";
			background: linear-gradient(90deg, rgba(12, 42, 49, .88) 0%, rgba(12, 42, 49, .66) 48%, rgba(12, 42, 49, .12) 100%);
		}

		.home-page .hero-slider .single-slider.home-hero-fallback {
			background-image: radial-gradient(circle at 82% 28%, rgba(93, 191, 166, .5), transparent 25%), linear-gradient(125deg, #123b45 0%, #087c78 100%);
		}

		.home-page .hero-content {
			max-width: 700px;
			margin: 0 !important;
		}

		.home-page .hero-content .home-eyebrow,
		.home-page .home-intro .home-eyebrow {
			display: inline-block;
			margin-bottom: 18px;
			padding: 8px 13px;
			border: 1px solid rgba(255, 255, 255, .35);
			border-radius: 30px;
			background: rgba(255, 255, 255, .12);
			color: #fff;
			font-size: 11px;
			font-weight: 700;
			letter-spacing: 1.6px;
		}

		.home-page .hero-content h1 {
			max-width: 690px;
			color: #fff;
			font-size: clamp(38px, 5vw, 62px);
			font-weight: 700;
			line-height: 1.12;
			overflow-wrap: anywhere;
		}

		.home-page .hero-content p {
			max-width: 570px;
			margin: 22px 0 0;
			padding: 0;
			color: rgba(255, 255, 255, .88);
			font-size: 17px;
			line-height: 1.8;
		}

		.home-page .hero-content .button {
			display: flex;
			align-items: center;
			gap: 18px;
			margin-top: 32px;
		}

		.home-page .hero-content .theme-btn,
		.home-page .home-intro .theme-btn {
			border: 0;
			border-radius: 6px;
			background: #d2a85a;
			color: #173b46;
			font-weight: 700;
			box-shadow: 0 10px 24px rgba(0, 0, 0, .14);
		}

		.home-page .hero-content .theme-btn:hover,
		.home-page .home-intro .theme-btn:hover {
			background: #fff;
			color: #087c78;
		}

		.home-page .home-intro {
			position: relative;
			overflow: hidden;
			padding: 96px 0 110px;
			background: #f5f9f8;
		}

		.home-page .home-intro::before {
			position: absolute;
			top: -180px;
			right: -120px;
			width: 440px;
			height: 440px;
			border: 1px solid rgba(8, 124, 120, .1);
			border-radius: 50%;
			content: "";
		}

		.home-page .home-intro .home-eyebrow {
			border-color: rgba(8, 124, 120, .18);
			background: var(--home-mint);
			color: var(--home-teal);
		}

		.home-page .home-intro h2 {
			margin: 0 0 18px;
			color: var(--home-ink);
			font-size: clamp(30px, 3.5vw, 44px);
			font-weight: 700;
			line-height: 1.2;
		}

		.home-page .home-intro p {
			max-width: 650px;
			margin-bottom: 28px;
			color: var(--home-muted);
			font-size: 16px;
			line-height: 1.9;
		}

		.home-page .home-intro-art {
			position: relative;
			display: flex;
			align-items: center;
			justify-content: center;
			min-height: 280px;
		}

		.home-page .home-intro-art::before,
		.home-page .home-intro-art::after {
			position: absolute;
			border-radius: 50%;
			content: "";
		}

		.home-page .home-intro-art::before {
			width: 260px;
			height: 260px;
			background: #e3f1ed;
		}

		.home-page .home-intro-art::after {
			width: 190px;
			height: 190px;
			border: 1px solid rgba(8, 124, 120, .23);
		}

		.home-page .home-intro-art img {
			position: relative;
			z-index: 1;
			max-width: min(230px, 75%);
			max-height: 200px;
			object-fit: contain;
		}

		.home-page .fun-fact {
			z-index: 2;
			margin-top: -56px;
			margin-bottom: 0;
			transform: none;
		}

		.home-page .fun-fact .count-box {
			padding: 16px;
			border: 1px solid #e8efed;
			border-radius: 12px;
			background: #fff;
			box-shadow: 0 18px 45px rgba(23, 59, 70, .1);
		}

		.home-page .fun-fact .single-count {
			height: 100%;
			padding: 18px 16px;
			border-right-color: #e8efed;
		}

		.home-page .fun-fact .row {
			align-items: stretch;
		}

		.home-page .fun-fact .single-count i {
			flex: 0 0 52px;
			width: 52px;
			height: 52px;
			margin-right: 14px;
			border-radius: 14px;
			background: var(--home-mint);
			color: var(--home-teal);
			font-size: 20px;
			line-height: 52px;
			text-align: center;
		}

		.home-page .single-count .main-count h3 {
			margin: 0 0 4px;
			color: var(--home-muted);
			font-size: 13px;
			font-weight: 600;
		}

		.home-page .single-count .main-count h6 {
			margin: 0;
			color: var(--home-ink);
			font-size: 23px;
			font-weight: 700;
		}

		.home-page .home-products {
			position: relative;
			overflow: hidden;
			padding: 78px 0 86px;
			background: #f5f9f8;
		}

		.home-page .home-products::before {
			position: absolute;
			top: -210px;
			left: -155px;
			width: 440px;
			height: 440px;
			border: 1px solid rgba(8, 124, 120, .1);
			border-radius: 50%;
			content: "";
			pointer-events: none;
		}

		.home-page .home-products > .container {
			position: relative;
			z-index: 1;
		}

		.home-page .products-heading {
			max-width: 700px;
			margin: 0 auto 34px;
			text-align: center;
		}

		.home-page .products-eyebrow {
			display: inline-block;
			margin-bottom: 13px;
			padding: 8px 13px;
			border: 1px solid rgba(8, 124, 120, .16);
			border-radius: 30px;
			background: var(--home-mint);
			color: var(--home-teal);
			font-size: 11px;
			font-weight: 700;
			letter-spacing: 1.4px;
		}

		.home-page .products-heading h2 {
			margin: 0 0 11px;
			color: var(--home-ink);
			font-size: clamp(30px, 3.5vw, 42px);
			font-weight: 700;
		}

		.home-page .products-heading p {
			margin: 0;
			color: var(--home-muted);
			font-size: 15px;
			line-height: 1.75;
		}

		.home-page .home-product-card {
			display: flex;
			height: 100%;
			flex-direction: column;
			overflow: hidden;
			border: 1px solid #e5eeeb;
			border-radius: 14px;
			background: #fff;
			box-shadow: 0 12px 32px rgba(23, 59, 70, .07);
			transition: transform .2s ease, box-shadow .2s ease;
		}

		.home-page .home-product-card:hover {
			transform: translateY(-4px);
			box-shadow: 0 18px 38px rgba(23, 59, 70, .12);
		}

		.home-page .home-product-visual {
			display: flex;
			align-items: center;
			justify-content: center;
			aspect-ratio: 4 / 3;
			overflow: hidden;
			padding: 16px;
			background: linear-gradient(145deg, #f1f7f5, #e1efea);
		}

		.home-page .home-product-visual img {
			width: 100%;
			height: 100%;
			object-fit: contain;
			transition: transform .3s ease;
		}

		.home-page .home-product-card:hover .home-product-visual img {
			transform: scale(1.04);
		}

		.home-page .home-product-placeholder {
			color: var(--home-teal);
			font-size: 48px;
		}

		.home-page .home-product-content {
			display: flex;
			flex: 1;
			flex-direction: column;
			padding: 20px;
		}

		.home-page .home-product-category {
			margin-bottom: 8px;
			color: var(--home-teal);
			font-size: 10px;
			font-weight: 700;
			letter-spacing: .9px;
			text-transform: uppercase;
		}

		.home-page .home-product-content h3 {
			margin: 0 0 12px;
			font-size: 18px;
			font-weight: 700;
			line-height: 1.4;
			overflow-wrap: anywhere;
		}

		.home-page .home-product-content h3 a {
			color: var(--home-ink);
		}

		.home-page .home-product-content h3 a:hover {
			color: var(--home-teal);
			text-decoration: none;
		}

		.home-page .home-product-price {
			margin: auto 0 15px;
			color: var(--home-teal);
			font-size: 17px;
			font-weight: 700;
		}

		.home-page .home-product-link {
			display: inline-flex;
			min-height: 41px;
			align-items: center;
			justify-content: center;
			gap: 8px;
			padding: 9px 13px;
			border: 1px solid var(--home-teal);
			border-radius: 6px;
			color: var(--home-teal);
			font-size: 12px;
			font-weight: 700;
			transition: color .2s ease, background .2s ease;
		}

		.home-page .home-product-link:hover {
			background: var(--home-teal);
			color: #fff;
			text-decoration: none;
		}

		.home-page .home-products-all {
			margin-top: 12px;
			text-align: center;
		}

		.home-page .home-products-all a {
			display: inline-flex;
			min-height: 46px;
			align-items: center;
			justify-content: center;
			gap: 9px;
			padding: 11px 20px;
			border-radius: 6px;
			background: var(--home-teal);
			color: #fff;
			font-size: 13px;
			font-weight: 700;
			transition: background .2s ease;
		}

		.home-page .home-products-all a:hover {
			background: var(--home-ink);
			text-decoration: none;
		}

		.home-page .products-empty {
			padding: 40px 20px;
			border: 1px dashed #cbded8;
			border-radius: 14px;
			background: rgba(255, 255, 255, .75);
			color: var(--home-muted);
			text-align: center;
		}

		.home-page .products-empty i {
			display: block;
			margin-bottom: 10px;
			color: var(--home-teal);
			font-size: 34px;
		}

		.home-page .products-empty p {
			margin: 0;
		}

		@media (max-width: 767px) {
			.home-page .hero-slider .single-slider {
				min-height: 560px;
				padding: 70px 0;
				background-position: 62% center;
			}

			.home-page .hero-slider .single-slider::before {
				background: linear-gradient(90deg, rgba(12, 42, 49, .88), rgba(12, 42, 49, .62));
			}

			.home-page .hero-content h1 {
				font-size: 38px;
				line-height: 1.16;
			}

			.home-page .hero-content p {
				font-size: 15px;
			}

			.home-page .home-intro {
				padding: 68px 0 90px;
			}

			.home-page .home-intro-art {
				min-height: 220px;
				margin-top: 25px;
			}

			.home-page .home-intro-art::before {
				width: 210px;
				height: 210px;
			}

			.home-page .home-intro-art::after {
				width: 155px;
				height: 155px;
			}

			.home-page .fun-fact .single-count {
				border-right: 0;
			}

			.home-page .home-products {
				padding: 58px 0 66px;
			}

			.home-page .home-product-content {
				padding: 17px;
			}
		}
	</style>

	<section class="hero-area" aria-label="Présentation de Top Santé Fukang">
		<div class="hero-slider">
			@if ($slides->isNotEmpty())
				@foreach ($slides as $slide)
					<div class="single-slider" style="background-image:url('{{ asset('storage/' . $slide->image) }}')">
						<div class="container">
							<div class="row">
								<div class="col-lg-8 col-md-10 col-12">
									<div class="hero-content">
										<span class="home-eyebrow">TOP SANTÉ FUKANG</span>
										<h1>{{ $slide->title }}</h1>
										<p>{{ $slide->description }}</p>
										<div class="button">
											@if ($slide->url && $slide->text_button)
												<a href="{{ $slide->url }}" class="theme-btn">{{ $slide->text_button }}</a>
											@endif
											@if ($slide->video_url)
												<div class="video-main">
													<div class="promo-video">
														<div class="waves-block">
															<div class="waves wave-1"></div>
															<div class="waves wave-2"></div>
															<div class="waves wave-3"></div>
														</div>
													</div>
													<a href="{{ $slide->video_url }}" class="video video-popup mfp-iframe" aria-label="Voir la vidéo de présentation"><i class="fa fa-play"></i></a>
												</div>
											@endif
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				@endforeach
			@else
				<div class="single-slider home-hero-fallback">
					<div class="container">
						<div class="row">
							<div class="col-lg-8 col-md-10 col-12">
								<div class="hero-content">
									<span class="home-eyebrow">TOP SANTÉ FUKANG</span>
									<h1>La santé et le savoir au cœur de nos engagements</h1>
									<p>Découvrez nos programmes, nos activités et nos produits dédiés au bien-être et à la santé.</p>
									<div class="button">
										<a href="{{ route('formations') }}" class="theme-btn">Découvrir nos programmes</a>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			@endif
		</div>
	</section>

	<section class="home-intro">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-7 col-12">
					<span class="home-eyebrow">BIENVENUE CHEZ TOP SANTÉ FUKANG</span>
					<h2>{{ $enterprise->name ?? 'La santé, avec vous et pour vous' }}</h2>
					@if (!empty($enterprise?->about))
						<p>{!! nl2br(e($enterprise->about)) !!}</p>
					@else
						<p>Nous accompagnons chacun dans son parcours de santé grâce à nos activités, nos programmes de formation et nos services.</p>
					@endif
					<a href="{{ route('about') }}" class="theme-btn">En savoir plus <i class="fa fa-arrow-right ml-2"></i></a>
				</div>
				<div class="col-lg-5 col-12">
					<div class="home-intro-art" aria-hidden="true">
						<img src="{{ asset('assets/img/logo_sans_fond.png') }}" alt="">
					</div>
				</div>
			</div>
		</div>
	</section>

	@if ($stats->isNotEmpty())
		<section class="fun-fact" aria-label="Top Santé Fukang en chiffres">
			<div class="container">
				<div class="count-box">
					<div class="row">
						@foreach ($stats->take(4) as $stat)
							@php
								$statName = \Illuminate\Support\Str::of($stat->name)->ascii()->lower()->value();
								$statIcon = 'fa-bar-chart';

								if (\Illuminate\Support\Str::contains($statName, ['pays', 'country', 'nation', 'couverture', 'zone'])) {
									$statIcon = 'fa-globe';
								} elseif (\Illuminate\Support\Str::contains($statName, ['client', 'personne', 'membre', 'equipe', 'utilisateur', 'beneficiaire'])) {
									$statIcon = 'fa-users';
								} elseif (\Illuminate\Support\Str::contains($statName, ['formation', 'apprenant', 'etudiant', 'programme', 'cours'])) {
									$statIcon = 'fa-graduation-cap';
								} elseif (\Illuminate\Support\Str::contains($statName, ['projet', 'realisation'])) {
									$statIcon = 'fa-briefcase';
								} elseif (\Illuminate\Support\Str::contains($statName, ['produit', 'vente', 'reference'])) {
									$statIcon = 'fa-shopping-bag';
								} elseif (\Illuminate\Support\Str::contains($statName, ['evenement', 'conference', 'annee', 'edition'])) {
									$statIcon = 'fa-calendar';
								} elseif (\Illuminate\Support\Str::contains($statName, ['support', 'accompagnement', 'service'])) {
									$statIcon = 'fa-life-ring';
								} elseif (\Illuminate\Support\Str::contains($statName, ['partenaire', 'collaboration'])) {
									$statIcon = 'fa-handshake-o';
								} elseif (\Illuminate\Support\Str::contains($statName, ['sante', 'soin', 'medical', 'bien-etre'])) {
									$statIcon = 'fa-heartbeat';
								}
							@endphp
							<div class="col-lg col-md-6 col-12">
								<div class="single-count {{ $loop->last ? 'last' : '' }}">
									<i class="fa {{ $statIcon }}" aria-hidden="true"></i>
									<div class="main-count">
										<h3>{{ $stat->name }}</h3>
										<h6><span class="counter">{{ $stat->value }}</span>+</h6>
									</div>
								</div>
							</div>
						@endforeach
					</div>
				</div>
			</div>
		</section>
	@endif

	<section class="home-products" aria-labelledby="home-products-title">
		<div class="container">
			<div class="products-heading">
				<span class="products-eyebrow"><i class="fa fa-leaf" aria-hidden="true"></i> Notre sélection</span>
				<h2 id="home-products-title">Nos produits</h2>
				<p>Découvrez une sélection de produits dédiés au bien-être et à la santé.</p>
			</div>

			@if ($products->isNotEmpty())
				<div class="row">
					@foreach ($products as $product)
						@php
							$imagePath = is_array($product->images) ? ($product->images[0] ?? null) : null;
						@endphp
						<div class="col-lg-3 col-md-6 col-12 mb-4" wire:key="home-product-{{ $product->id }}">
							<article class="home-product-card">
								<a
									class="home-product-visual {{ $imagePath ? '' : 'home-product-placeholder' }}"
									href="{{ route('produit', ['slug' => $product->slug]) }}"
									aria-label="Découvrir {{ $product->name }}">
									@if ($imagePath)
										<img src="{{ asset('storage/' . $imagePath) }}" alt="{{ $product->name }}" loading="lazy">
									@else
										<i class="fa fa-leaf" aria-hidden="true"></i>
									@endif
								</a>
								<div class="home-product-content">
									@if ($product->category)
										<span class="home-product-category">{{ $product->category->name }}</span>
									@endif
									<h3><a href="{{ route('produit', ['slug' => $product->slug]) }}">{{ $product->name }}</a></h3>
									@if ($product->price !== null && $product->price !== '')
										<p class="home-product-price">{{ number_format((float) $product->price, 2) }} {{ $product->devise }}</p>
									@endif
									<a class="home-product-link" href="{{ route('produit', ['slug' => $product->slug]) }}">
										Voir le produit <i class="fa fa-arrow-right" aria-hidden="true"></i>
									</a>
								</div>
							</article>
						</div>
					@endforeach
				</div>
			@else
				<div class="products-empty">
					<i class="fa fa-shopping-bag" aria-hidden="true"></i>
					<p>Aucun produit n’est publié pour le moment.</p>
				</div>
			@endif

			<div class="home-products-all">
				<a href="{{ route('produits') }}">Voir tous les produits <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
			</div>
		</div>
	</section>
</div>
