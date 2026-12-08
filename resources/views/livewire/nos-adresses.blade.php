<div class="addresses-page">
	<style>
		.addresses-page {
			--address-ink: #173b46;
			--address-teal: #087c78;
			--address-mint: #eaf6f3;
			--address-muted: #63777c;
		}

		.addresses-page .breadcrumbs {
			position: relative;
			overflow: hidden;
			padding: 72px 0;
			background-image: linear-gradient(110deg, rgba(18, 59, 69, .96), rgba(8, 124, 120, .82)), url('{{ asset('assets/img/footer-bg.jpg') }}') !important;
			background-position: center;
			background-size: cover;
		}

		.addresses-page .breadcrumbs-content {
			padding-right: 20px;
		}

		.addresses-page .breadcrumbs-content h2 {
			margin-bottom: 12px;
			font-size: clamp(32px, 4vw, 46px);
		}

		.addresses-page .breadcrumbs-content h2::before {
			background: #d2a85a;
		}

		.addresses-page .breadcrumbs-menu {
			padding-top: 40px;
		}

		.addresses-page .addresses-section {
			position: relative;
			overflow: hidden;
			padding: 78px 0 90px;
			background: #f5f9f8;
		}

		.addresses-page .addresses-section::before {
			position: absolute;
			top: -210px;
			right: -150px;
			width: 460px;
			height: 460px;
			border: 1px solid rgba(8, 124, 120, .1);
			border-radius: 50%;
			content: "";
		}

		.addresses-page .addresses-heading {
			margin-bottom: 38px;
		}

		.addresses-page .addresses-kicker {
			display: inline-flex;
			align-items: center;
			gap: 8px;
			margin-bottom: 14px;
			padding: 8px 13px;
			border: 1px solid rgba(8, 124, 120, .16);
			border-radius: 30px;
			background: var(--address-mint);
			color: var(--address-teal);
			font-size: 11px;
			font-weight: 700;
			letter-spacing: 1.4px;
			text-transform: uppercase;
		}

		.addresses-page .addresses-heading h1 {
			margin: 0 0 12px;
			color: var(--address-ink);
			font-size: clamp(30px, 3.8vw, 42px);
			font-weight: 700;
		}

		.addresses-page .addresses-heading p {
			max-width: 650px;
			margin: 0 auto;
			color: var(--address-muted);
			font-size: 16px;
			line-height: 1.8;
		}

		.addresses-page .address-card {
			position: relative;
			height: 100%;
			overflow: hidden;
			border: 1px solid #e5eeeb;
			border-radius: 15px;
			background: #fff;
			box-shadow: 0 14px 36px rgba(23, 59, 70, .07);
			transition: transform .2s ease, box-shadow .2s ease;
		}

		.addresses-page .address-card:hover {
			transform: translateY(-5px);
			box-shadow: 0 20px 42px rgba(23, 59, 70, .13);
		}

		.addresses-page .address-visual {
			position: relative;
			overflow: hidden;
			aspect-ratio: 16 / 10;
			background: #dcece7;
		}

		.addresses-page .address-visual img {
			display: block;
			width: 100%;
			height: 100%;
			object-fit: cover;
			object-position: center;
			transition: transform .35s ease;
		}

		.addresses-page .address-card:hover .address-visual img {
			transform: scale(1.035);
		}

		.addresses-page .address-visual::after {
			position: absolute;
			inset: 40% 0 0;
			background: linear-gradient(transparent, rgba(12, 42, 49, .24));
			content: "";
		}

		.addresses-page .address-visual-placeholder {
			display: flex;
			align-items: center;
			justify-content: center;
			background: radial-gradient(circle at 75% 25%, rgba(255, 255, 255, .36), transparent 28%), linear-gradient(145deg, #dcece7, #b9d8ce);
			color: var(--address-teal);
		}

		.addresses-page .address-visual-placeholder i {
			font-size: 48px;
		}

		.addresses-page .address-index {
			position: absolute;
			top: 16px;
			left: 16px;
			z-index: 1;
			display: flex;
			align-items: center;
			justify-content: center;
			width: 38px;
			height: 38px;
			border: 1px solid rgba(255, 255, 255, .45);
			border-radius: 50%;
			background: rgba(18, 59, 69, .82);
			color: #fff;
			font-size: 11px;
			font-weight: 700;
			backdrop-filter: blur(6px);
		}

		.addresses-page .address-body {
			display: flex;
			flex-direction: column;
			min-height: 230px;
			padding: 24px;
		}

		.addresses-page .address-location {
			display: inline-flex;
			align-items: center;
			gap: 7px;
			margin-bottom: 10px;
			color: var(--address-teal);
			font-size: 12px;
			font-weight: 700;
			letter-spacing: .5px;
			text-transform: uppercase;
		}

		.addresses-page .address-body h3 {
			margin: 0 0 12px;
			color: var(--address-ink);
			font-size: 21px;
			font-weight: 700;
			line-height: 1.35;
		}

		.addresses-page .address-lines {
			margin-bottom: 20px;
			color: var(--address-muted);
			font-size: 14px;
			line-height: 1.7;
		}

		.addresses-page .address-lines p {
			margin: 0;
			color: inherit;
			line-height: inherit;
		}

		.addresses-page .address-map-link {
			display: inline-flex;
			align-items: center;
			gap: 9px;
			align-self: flex-start;
			margin-top: auto;
			padding: 11px 15px;
			border: 1px solid rgba(8, 124, 120, .2);
			border-radius: 6px;
			background: var(--address-mint);
			color: var(--address-teal);
			font-size: 13px;
			font-weight: 700;
			transition: color .2s ease, background .2s ease;
		}

		.addresses-page .address-map-link:hover {
			background: var(--address-teal);
			color: #fff;
		}

		.addresses-page .addresses-empty {
			padding: 48px 24px;
			border: 1px dashed #cbded8;
			border-radius: 15px;
			background: rgba(255, 255, 255, .75);
			color: var(--address-muted);
			text-align: center;
		}

		.addresses-page .addresses-empty i {
			display: block;
			margin-bottom: 12px;
			color: var(--address-teal);
			font-size: 34px;
		}

		.addresses-page .addresses-empty h2 {
			margin: 0 0 8px;
			color: var(--address-ink);
			font-size: 22px;
		}

		.addresses-page .addresses-empty p {
			margin: 0;
		}

		@media (max-width: 767px) {
			.addresses-page .breadcrumbs {
				padding: 52px 0;
			}

			.addresses-page .breadcrumbs-menu {
				float: none;
				padding-top: 22px;
				text-align: left;
			}

			.addresses-page .addresses-section {
				padding: 58px 0 68px;
			}

			.addresses-page .addresses-heading {
				margin-bottom: 28px;
			}

			.addresses-page .address-body {
				min-height: 0;
				padding: 21px;
			}
		}
	</style>

	<div class="breadcrumbs site-breadcrumbs">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-7 col-md-7 col-12">
					<div class="breadcrumbs-content">
						<h2>Nos adresses</h2>
						<p>Retrouvez nos lieux d’accueil et préparez votre itinéraire.</p>
					</div>
				</div>
				<div class="col-lg-5 col-md-5 col-12">
					<div class="breadcrumbs-menu">
						<ul>
							<li><a href="{{ route('home') }}">Accueil</a><i class="fa fa-angle-double-right"></i></li>
							<li class="active"><a href="{{ route('nos-adresses') }}">Nos adresses</a></li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>

	<section class="addresses-section">
		<div class="container">
			<div class="addresses-heading text-center">
				<span class="addresses-kicker"><i class="fa fa-map-marker" aria-hidden="true"></i> Nous trouver</span>
				<h1>Nos lieux d’accueil</h1>
				<p>Consultez les informations de chaque adresse et ouvrez sa localisation sur Google Maps.</p>
			</div>

			@if ($addresses->isNotEmpty())
				<div class="row">
					@foreach ($addresses as $address)
						@php
							$mapQuery = $address->latitude && $address->longitude
								? $address->latitude . ',' . $address->longitude
								: implode(', ', array_filter([$address->address, $address->city, $address->country, $address->name]));
						@endphp
						<div class="col-lg-4 col-md-6 col-12 mb-4">
							<article class="address-card">
								@if ($address->image)
									<div class="address-visual">
										<img src="{{ asset('storage/' . $address->image) }}" alt="{{ $address->name }}" loading="lazy">
										<span class="address-index">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
									</div>
								@else
									<div class="address-visual address-visual-placeholder">
										<i class="fa fa-map-marker" aria-hidden="true"></i>
										<span class="address-index">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
									</div>
								@endif
								<div class="address-body">
									@if ($address->city || $address->country)
										<span class="address-location"><i class="fa fa-map-pin" aria-hidden="true"></i> {{ collect([$address->city, $address->country])->filter()->implode(', ') }}</span>
									@endif
									<h3>{{ $address->name }}</h3>
									<div class="address-lines">
										@if ($address->address)
											<p>{{ $address->address }}</p>
										@endif
									</div>
									@if ($mapQuery)
										<a class="address-map-link" href="https://www.google.com/maps/search/?api=1&amp;query={{ urlencode($mapQuery) }}" target="_blank" rel="noopener noreferrer">
											<i class="fa fa-location-arrow" aria-hidden="true"></i> Voir l’itinéraire
										</a>
									@endif
								</div>
							</article>
						</div>
					@endforeach
				</div>
			@else
				<div class="addresses-empty">
					<i class="fa fa-map-o" aria-hidden="true"></i>
					<h2>Aucune adresse disponible</h2>
					<p>Les lieux d’accueil seront ajoutés prochainement.</p>
				</div>
			@endif
		</div>
	</section>
</div>
