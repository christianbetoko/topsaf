<div class="about-page" lang="fr">
	<style>
		.about-page {
			--about-ink: #173b46;
			--about-teal: #087c78;
			--about-mint: #eaf6f3;
			--about-muted: #52676d;
		}

		.about-page .breadcrumbs {
			position: relative;
			overflow: hidden;
			padding: 74px 0;
			background-image: linear-gradient(110deg, rgba(18, 59, 69, .96), rgba(8, 124, 120, .82)), url('{{ asset('assets/img/footer-bg.jpg') }}') !important;
			background-position: center;
			background-size: cover;
		}

		.about-page .breadcrumbs-content {
			padding-right: 20px;
		}

		.about-page .breadcrumbs-content h2 {
			margin-bottom: 12px;
			font-size: clamp(32px, 4vw, 46px);
		}

		.about-page .breadcrumbs-content h2::before {
			background: #d2a85a;
		}

		.about-page .breadcrumbs-menu {
			padding-top: 40px;
		}

		.about-page .about-intro {
			position: relative;
			overflow: hidden;
			padding: 88px 0;
			background: #f5f9f8;
		}

		.about-page .about-intro::before {
			position: absolute;
			top: -210px;
			right: -140px;
			width: 480px;
			height: 480px;
			border: 1px solid rgba(8, 124, 120, .1);
			border-radius: 50%;
			content: "";
		}

		.about-page .about-kicker {
			display: inline-flex;
			align-items: center;
			gap: 8px;
			margin-bottom: 16px;
			padding: 8px 13px;
			border: 1px solid rgba(8, 124, 120, .16);
			border-radius: 30px;
			background: var(--about-mint);
			color: var(--about-teal);
			font-size: 11px;
			font-weight: 700;
			letter-spacing: 1.4px;
			text-transform: uppercase;
		}

		.about-page .about-copy h1 {
			margin: 0 0 18px;
			color: var(--about-ink);
			font-size: clamp(34px, 4.5vw, 52px);
			font-weight: 700;
			line-height: 1.15;
			overflow-wrap: anywhere;
		}

		.about-page .about-copy .about-slogan {
			margin-bottom: 14px;
			color: var(--about-teal);
			font-size: 18px;
			font-weight: 600;
		}

		.about-page .about-copy > p {
			max-width: 650px;
			margin-bottom: 26px;
			color: var(--about-muted);
			font-size: 17px;
			line-height: 1.85;
			text-align: justify;
			hyphens: auto;
		}

		.about-page .about-contact-link {
			display: inline-flex;
			align-items: center;
			gap: 10px;
			padding: 13px 20px;
			border-radius: 6px;
			background: var(--about-teal);
			color: #fff;
			font-weight: 600;
			transition: background .2s ease, transform .2s ease;
		}

		.about-page .about-contact-link:hover {
			transform: translateY(-2px);
			background: var(--about-ink);
			color: #fff;
		}

		.about-page .about-visual {
			position: relative;
			display: flex;
			align-items: center;
			justify-content: center;
			aspect-ratio: 3 / 2;
			margin-left: 25px;
			overflow: hidden;
			border-radius: 24px;
			background: radial-gradient(circle at 78% 20%, rgba(255, 255, 255, .18), transparent 28%), linear-gradient(145deg, #123b45, #087c78);
			box-shadow: 0 24px 55px rgba(23, 59, 70, .16);
		}

		.about-page .about-visual::before {
			position: absolute;
			right: 0;
			bottom: 0;
			left: 0;
			z-index: 1;
			height: 38%;
			content: "";
			background: linear-gradient(transparent, rgba(12, 42, 49, .42));
		}

		.about-page .about-visual::after {
			position: absolute;
			bottom: 66px;
			left: 18px;
			z-index: 2;
			width: 34px;
			height: 3px;
			border-radius: 3px;
			background: #d2a85a;
			content: "";
		}

		.about-page .about-visual img {
			position: absolute;
			inset: 0;
			z-index: 0;
			width: 100%;
			height: 100%;
			max-width: none;
			max-height: none;
			object-fit: cover;
			object-position: center;
		}

		.about-page .about-visual.has-brand-logo img {
			position: relative;
			inset: auto;
			z-index: 1;
			width: auto;
			height: auto;
			max-width: 65%;
			max-height: 220px;
			object-fit: contain;
			filter: drop-shadow(0 10px 24px rgba(0, 0, 0, .14));
		}

		.about-page .about-visual.has-brand-logo::before {
			inset: 50% auto auto 50%;
			width: 330px;
			height: 330px;
			transform: translate(-50%, -50%);
			border: 1px solid rgba(255, 255, 255, .2);
			border-radius: 50%;
			background: transparent;
		}

		.about-page .about-visual.has-brand-logo::after {
			bottom: auto;
			left: 50%;
			width: 245px;
			height: 245px;
			transform: translateX(-50%);
			border: 1px solid rgba(255, 255, 255, .2);
			border-radius: 50%;
			background: transparent;
		}

		.about-page .about-visual-caption {
			position: absolute;
			right: auto;
			bottom: 18px;
			left: 18px;
			z-index: 2;
			padding: 8px 12px;
			border-radius: 30px;
			background: rgba(18, 59, 69, .82);
			color: #fff;
			font-size: 11px;
			font-weight: 600;
			letter-spacing: .8px;
			text-align: center;
			text-transform: uppercase;
		}

		.about-page .about-details {
			padding: 82px 0;
			background: #fff;
		}

		.about-page .about-section-heading {
			margin-bottom: 26px;
		}

		.about-page .about-section-heading h2 {
			margin: 0;
			color: var(--about-ink);
			font-size: clamp(28px, 3.5vw, 40px);
			font-weight: 700;
			line-height: 1.2;
		}

		.about-page .about-section-heading .about-kicker {
			margin-bottom: 12px;
		}

		.about-page .about-rich-content {
			color: var(--about-muted);
			font-size: 17px;
			line-height: 1.85;
			text-align: justify;
			hyphens: auto;
		}

		.about-page .about-rich-content p {
			margin-bottom: 16px;
			color: inherit;
			line-height: inherit;
			text-align: inherit;
		}

		.about-page .about-rich-content ul,
		.about-page .about-rich-content ol {
			margin: 0 0 18px;
			padding-left: 22px;
		}

		.about-page .about-rich-content li {
			margin-bottom: 7px;
			text-align: justify;
		}

		.about-page .about-rich-content.has-images img {
			display: block;
			width: auto !important;
			height: auto !important;
			max-width: 100% !important;
			max-height: 80vh;
			margin: 24px auto;
			border-radius: 12px;
			object-fit: contain;
			box-shadow: 0 12px 30px rgba(23, 59, 70, .12);
		}

		.about-page .about-principles {
			padding: 78px 0;
			background: #f5f9f8;
		}

		.about-page .about-principle-card {
			display: flex;
			height: 100%;
			gap: 18px;
			padding: 28px;
			border: 1px solid #e7efec;
			border-radius: 14px;
			background: #fff;
			box-shadow: 0 12px 32px rgba(23, 59, 70, .06);
		}

		.about-page .about-principle-icon {
			display: flex;
			flex: 0 0 50px;
			align-items: center;
			justify-content: center;
			width: 50px;
			height: 50px;
			border-radius: 14px;
			background: var(--about-mint);
			color: var(--about-teal);
			font-size: 20px;
		}

		.about-page .about-principle-card h3 {
			margin: 4px 0 10px;
			color: var(--about-ink);
			font-size: 20px;
			font-weight: 700;
		}

		.about-page .about-principle-card p {
			margin: 0;
			color: var(--about-muted);
			font-size: 16px;
			line-height: 1.85;
			text-align: justify;
			hyphens: auto;
		}

		.about-page .about-history {
			padding: 82px 0;
			background: #fff;
		}

		.about-page .about-history-content {
			position: relative;
			padding: 28px 32px;
			border-left: 3px solid #d2a85a;
			border-radius: 0 12px 12px 0;
			background: #f5f9f8;
		}

		.about-page .about-empty {
			padding: 80px 20px;
			color: var(--about-muted);
			text-align: center;
		}

		@media (max-width: 767px) {
			.about-page .breadcrumbs {
				padding: 54px 0;
			}

			.about-page .breadcrumbs-menu {
				float: none;
				padding-top: 22px;
				text-align: left;
			}

			.about-page .about-intro,
			.about-page .about-details,
			.about-page .about-principles,
			.about-page .about-history {
				padding: 60px 0;
			}

			.about-page .about-visual {
				margin: 38px 0 0;
			}

			.about-page .about-visual.has-brand-logo::before {
				width: 250px;
				height: 250px;
			}

			.about-page .about-visual.has-brand-logo::after {
				width: 185px;
				height: 185px;
			}

			.about-page .about-principle-card {
				padding: 22px;
			}
		}
	</style>

	<div class="breadcrumbs site-breadcrumbs">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-7 col-md-7 col-12">
					<div class="breadcrumbs-content">
						<h2>À propos</h2>
						<p>Découvrez Top Santé Fukang et les engagements qui nous animent.</p>
					</div>
				</div>
				<div class="col-lg-5 col-md-5 col-12">
					<div class="breadcrumbs-menu">
						<ul>
							<li><a href="{{ route('home') }}">Accueil</a><i class="fa fa-angle-double-right"></i></li>
							<li class="active"><a href="{{ route('about') }}">À propos</a></li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>

	@if ($enterprise)
		@php
			$aboutLogo = $enterprise->logo_sans_fond ?: ($enterprise->logo ?: $enterprise->logo2);
		@endphp

		<section class="about-intro">
			<div class="container">
				<div class="row align-items-center">
					<div class="col-lg-7 col-12">
						<div class="about-copy">
							<span class="about-kicker"><i class="fa fa-heartbeat" aria-hidden="true"></i> Notre identité</span>
							@if ($enterprise->slogan)
								<p class="about-slogan">{{ $enterprise->slogan }}</p>
							@endif
							<h1>{{ $enterprise->name ?: 'Top Santé Fukang' }}</h1>
							@if ($enterprise->about)
								<p>{{ $enterprise->about }}</p>
							@else
								<p>Découvrez notre mission, notre vision et notre histoire.</p>
							@endif
							<a href="{{ route('contact') }}" class="about-contact-link">Nous contacter <i class="fa fa-arrow-right" aria-hidden="true"></i></a>
						</div>
					</div>
					<div class="col-lg-5 col-12">
						<div class="about-visual {{ $enterprise->logo ? '' : 'has-brand-logo' }}">
							@if ($enterprise->logo)
								<img src="{{ asset('storage/' . $enterprise->logo) }}" alt="Logo {{ $enterprise->name ?: 'Top Santé Fukang' }}">
							@else
								<img src="{{ asset('assets/img/logo_sans_fond.png') }}" alt="Logo Top Santé Fukang">
							@endif
							<span class="about-visual-caption">Santé · Formation · Bien-être</span>
						</div>
					</div>
				</div>
			</div>
		</section>

		@if ($enterprise->description)
			@php($descriptionHasImages = preg_match('/<img\b/i', $enterprise->description) === 1)
			<section class="about-details">
				<div class="container">
					<div class="row">
						<div class="col-lg-8 offset-lg-2 col-12">
							<div class="about-section-heading text-center">
								<span class="about-kicker">Qui sommes-nous ?</span>
								<h2>Une équipe engagée pour la santé</h2>
							</div>
							<div class="about-rich-content {{ $descriptionHasImages ? 'has-images' : '' }}">
								{!! $enterprise->description !!}
							</div>
						</div>
					</div>
				</div>
			</section>
		@endif

		@if ($enterprise->mission || $enterprise->vision)
			<section class="about-principles">
				<div class="container">
					<div class="row mb-4">
						<div class="col-lg-8 col-12">
							<div class="about-section-heading">
								<span class="about-kicker">Nos engagements</span>
								<h2>Ce qui guide notre action</h2>
							</div>
						</div>
					</div>
					<div class="row">
						@if ($enterprise->mission)
							<div class="col-lg-6 col-12 mb-4">
								<div class="about-principle-card">
									<div class="about-principle-icon"><i class="fa fa-bullseye" aria-hidden="true"></i></div>
									<div>
										<h3>Notre mission</h3>
										<p>{{ $enterprise->mission }}</p>
									</div>
								</div>
							</div>
						@endif
						@if ($enterprise->vision)
							<div class="col-lg-6 col-12 mb-4">
								<div class="about-principle-card">
									<div class="about-principle-icon"><i class="fa fa-eye" aria-hidden="true"></i></div>
									<div>
										<h3>Notre vision</h3>
										<p>{{ $enterprise->vision }}</p>
									</div>
								</div>
							</div>
						@endif
					</div>
				</div>
			</section>
		@endif

		@if ($enterprise->historique)
			<section class="about-history">
				<div class="container">
					<div class="row">
						<div class="col-lg-8 offset-lg-2 col-12">
							<div class="about-section-heading">
								<span class="about-kicker"><i class="fa fa-history" aria-hidden="true"></i> Notre parcours</span>
								<h2>Notre histoire</h2>
							</div>
							<div class="about-history-content about-rich-content">
								{!! $enterprise->historique !!}
							</div>
						</div>
					</div>
				</div>
			</section>
		@endif
	@else
		<div class="about-empty">
			<div class="container">
				<p>Les informations de l’entreprise ne sont pas encore disponibles.</p>
			</div>
		</div>
	@endif
</div>
