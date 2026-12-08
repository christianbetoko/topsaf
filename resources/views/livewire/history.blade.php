<div class="history-page">
	<style>
		.history-page {
			--history-ink: #173b46;
			--history-teal: #087c78;
			--history-mint: #eaf6f3;
			--history-muted: #63777c;
		}

		.history-page .breadcrumbs {
			position: relative;
			overflow: hidden;
			padding: 72px 0;
			background-image: linear-gradient(110deg, rgba(18, 59, 69, .96), rgba(8, 124, 120, .82)), url('{{ asset('assets/img/footer-bg.jpg') }}') !important;
			background-position: center;
			background-size: cover;
		}

		.history-page .breadcrumbs-content {
			padding-right: 20px;
		}

		.history-page .breadcrumbs-content h2 {
			margin-bottom: 12px;
			font-size: clamp(32px, 4vw, 46px);
		}

		.history-page .breadcrumbs-content h2::before {
			background: #d2a85a;
		}

		.history-page .breadcrumbs-menu {
			padding-top: 40px;
		}

		.history-page .history-intro {
			padding: 72px 0 64px;
			background: #f5f9f8;
		}

		.history-page .history-kicker {
			display: inline-flex;
			align-items: center;
			gap: 8px;
			margin-bottom: 14px;
			padding: 8px 13px;
			border: 1px solid rgba(8, 124, 120, .16);
			border-radius: 30px;
			background: var(--history-mint);
			color: var(--history-teal);
			font-size: 11px;
			font-weight: 700;
			letter-spacing: 1.4px;
			text-transform: uppercase;
		}

		.history-page .history-intro h1 {
			margin: 0 0 20px;
			color: var(--history-ink);
			font-size: clamp(32px, 4.5vw, 48px);
			font-weight: 700;
			line-height: 1.18;
		}

		.history-page .history-copy {
			padding: 26px 30px;
			border-left: 3px solid #d2a85a;
			border-radius: 0 12px 12px 0;
			background: #fff;
			box-shadow: 0 12px 32px rgba(23, 59, 70, .06);
			color: var(--history-muted);
			font-size: 16px;
			line-height: 1.9;
		}

		.history-page .history-copy p {
			margin: 0 0 14px;
			color: inherit;
			line-height: inherit;
		}

		.history-page .history-copy p:last-child {
			margin-bottom: 0;
		}

		.history-page .history-copy ul,
		.history-page .history-copy ol {
			margin: 0 0 16px;
			padding-left: 22px;
		}

		.history-page .history-photos {
			padding: 78px 0 88px;
			background: #fff;
		}

		.history-page .history-section-heading {
			margin-bottom: 42px;
		}

		.history-page .history-section-heading h2 {
			margin: 0 0 10px;
			color: var(--history-ink);
			font-size: clamp(28px, 3.5vw, 40px);
			font-weight: 700;
		}

		.history-page .history-section-heading p {
			margin: 0;
			color: var(--history-muted);
			font-size: 16px;
		}

		.history-page .history-timeline {
			position: relative;
		}

		.history-page .history-timeline::before {
			position: absolute;
			top: 20px;
			bottom: 20px;
			left: 50%;
			width: 2px;
			transform: translateX(-50%);
			background: #dcebe7;
			content: "";
		}

		.history-page .history-event {
			position: relative;
			width: calc(50% - 38px);
			margin-bottom: 42px;
		}

		.history-page .history-event:nth-child(even) {
			margin-left: calc(50% + 38px);
		}

		.history-page .history-event:last-child {
			margin-bottom: 0;
		}

		.history-page .history-marker {
			position: absolute;
			top: 22px;
			right: -57px;
			z-index: 2;
			display: flex;
			align-items: center;
			justify-content: center;
			width: 38px;
			height: 38px;
			border: 4px solid #fff;
			border-radius: 50%;
			background: var(--history-teal);
			color: #fff;
			font-size: 10px;
			font-weight: 700;
			box-shadow: 0 0 0 1px #cfe2dc;
		}

		.history-page .history-event:nth-child(even) .history-marker {
			right: auto;
			left: -57px;
		}

		.history-page .history-card {
			overflow: hidden;
			border: 1px solid #e8efed;
			border-radius: 14px;
			background: #fff;
			box-shadow: 0 14px 36px rgba(23, 59, 70, .08);
			transition: transform .2s ease, box-shadow .2s ease;
		}

		.history-page .history-card:hover {
			transform: translateY(-4px);
			box-shadow: 0 20px 42px rgba(23, 59, 70, .13);
		}

		.history-page .history-photo {
			overflow: hidden;
			aspect-ratio: 3 / 2;
			background: var(--history-mint);
		}

		.history-page .history-photo img {
			display: block;
			width: 100%;
			height: 100%;
			object-fit: cover;
			object-position: center;
			transition: transform .35s ease;
		}

		.history-page .history-card:hover .history-photo img {
			transform: scale(1.035);
		}

		.history-page .history-card-content {
			padding: 22px 24px 25px;
		}

		.history-page .history-card-content h3 {
			margin: 0 0 8px;
			color: var(--history-ink);
			font-size: 20px;
			font-weight: 700;
		}

		.history-page .history-card-content p {
			margin: 0;
			color: var(--history-muted);
			font-size: 14px;
			line-height: 1.75;
		}

		.history-page .history-empty {
			padding: 30px;
			border: 1px dashed #cbded8;
			border-radius: 14px;
			background: #f5f9f8;
			color: var(--history-muted);
			text-align: center;
		}

		.history-page .history-empty i {
			display: block;
			margin-bottom: 12px;
			color: var(--history-teal);
			font-size: 30px;
		}

		@media (max-width: 767px) {
			.history-page .breadcrumbs {
				padding: 52px 0;
			}

			.history-page .breadcrumbs-menu {
				float: none;
				padding-top: 22px;
				text-align: left;
			}

			.history-page .history-intro {
				padding: 58px 0;
			}

			.history-page .history-copy {
				padding: 21px;
			}

			.history-page .history-photos {
				padding: 60px 0 68px;
			}

			.history-page .history-section-heading {
				margin-bottom: 30px;
			}

			.history-page .history-timeline {
				padding-left: 30px;
			}

			.history-page .history-timeline::before {
				left: 12px;
				transform: none;
			}

			.history-page .history-event,
			.history-page .history-event:nth-child(even) {
				width: 100%;
				margin: 0 0 26px;
			}

			.history-page .history-marker,
			.history-page .history-event:nth-child(even) .history-marker {
				top: 18px;
				right: auto;
				left: -36px;
				width: 34px;
				height: 34px;
			}
		}
	</style>

	<div class="breadcrumbs site-breadcrumbs">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-7 col-md-7 col-12">
					<div class="breadcrumbs-content">
						<h2>Historique</h2>
						<p>Les grandes étapes du parcours de {{ $enterprise->name ?? 'Top Santé Fukang' }}.</p>
					</div>
				</div>
				<div class="col-lg-5 col-md-5 col-12">
					<div class="breadcrumbs-menu">
						<ul>
							<li><a href="{{ route('home') }}">Accueil</a><i class="fa fa-angle-double-right"></i></li>
							<li class="active"><a href="{{ route('history') }}">Historique</a></li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>

	@if ($enterprise)
		@if ($enterprise->historique)
			<section class="history-intro">
				<div class="container">
					<div class="row">
						<div class="col-lg-8 offset-lg-2 col-12">
							<div class="text-center mb-4">
								<span class="history-kicker"><i class="fa fa-history" aria-hidden="true"></i> Notre parcours</span>
								<h1>L’histoire de {{ $enterprise->name ?: 'Top Santé Fukang' }}</h1>
							</div>
							<div class="history-copy">
								{!! $enterprise->historique !!}
							</div>
						</div>
					</div>
				</div>
			</section>
		@endif

		@if ($historyPhotos->isNotEmpty())
			<section class="history-photos">
				<div class="container">
					<div class="row">
						<div class="col-lg-8 offset-lg-2 col-12">
							<div class="history-section-heading text-center">
								<span class="history-kicker">En images</span>
								<h2>Les étapes de notre parcours</h2>
								<p>Quelques repères marquants de notre histoire.</p>
							</div>
						</div>
					</div>
					<div class="history-timeline">
						@foreach ($historyPhotos as $photo)
							<article class="history-event">
								<span class="history-marker" aria-label="Étape {{ $loop->iteration }}">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
								<div class="history-card">
									<div class="history-photo">
										<img src="{{ asset('storage/' . $photo->image) }}" alt="{{ $photo->title }}" loading="lazy">
									</div>
									<div class="history-card-content">
										<h3>{{ $photo->title }}</h3>
										@if ($photo->description)
											<p>{{ $photo->description }}</p>
										@endif
									</div>
								</div>
							</article>
						@endforeach
					</div>
				</div>
			</section>
		@elseif (!$enterprise->historique)
			<section class="history-photos">
				<div class="container">
					<div class="history-empty">
						<i class="fa fa-picture-o" aria-hidden="true"></i>
						<p class="mb-0">Les informations historiques seront bientôt disponibles.</p>
					</div>
				</div>
			</section>
		@endif
	@else
		<section class="history-photos">
			<div class="container">
				<div class="history-empty">
					<i class="fa fa-info-circle" aria-hidden="true"></i>
					<p class="mb-0">Les informations de l’entreprise ne sont pas encore disponibles.</p>
				</div>
			</div>
		</section>
	@endif
</div>
