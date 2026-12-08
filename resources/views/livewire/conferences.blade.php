<div class="conferences-page">
	<style>
		.conferences-page {
			--conference-ink: #173b46;
			--conference-teal: #087c78;
			--conference-mint: #eaf6f3;
			--conference-muted: #63777c;
		}

		.conferences-page .breadcrumbs {
			position: relative;
			overflow: hidden;
			padding: 72px 0;
			background-image: linear-gradient(110deg, rgba(18, 59, 69, .96), rgba(8, 124, 120, .82)), url('{{ asset('assets/img/footer-bg.jpg') }}') !important;
			background-position: center;
			background-size: cover;
		}

		.conferences-page .breadcrumbs-content {
			padding-right: 20px;
		}

		.conferences-page .breadcrumbs-content h2 {
			margin-bottom: 12px;
			font-size: clamp(32px, 4vw, 46px);
		}

		.conferences-page .breadcrumbs-content h2::before {
			background: #d2a85a;
		}

		.conferences-page .breadcrumbs-menu {
			padding-top: 40px;
		}

		.conferences-page .conferences-section {
			position: relative;
			overflow: hidden;
			padding: 78px 0 90px;
			background: #f5f9f8;
		}

		.conferences-page .conferences-section::before {
			position: absolute;
			top: -210px;
			right: -150px;
			width: 460px;
			height: 460px;
			border: 1px solid rgba(8, 124, 120, .1);
			border-radius: 50%;
			content: "";
		}

		.conferences-page .conferences-heading {
			margin-bottom: 38px;
		}

		.conferences-page .conferences-kicker {
			display: inline-flex;
			align-items: center;
			gap: 8px;
			margin-bottom: 14px;
			padding: 8px 13px;
			border: 1px solid rgba(8, 124, 120, .16);
			border-radius: 30px;
			background: var(--conference-mint);
			color: var(--conference-teal);
			font-size: 11px;
			font-weight: 700;
			letter-spacing: 1.4px;
			text-transform: uppercase;
		}

		.conferences-page .conferences-heading h1 {
			margin: 0 0 12px;
			color: var(--conference-ink);
			font-size: clamp(30px, 3.8vw, 42px);
			font-weight: 700;
		}

		.conferences-page .conferences-heading p {
			max-width: 650px;
			margin: 0 auto;
			color: var(--conference-muted);
			font-size: 16px;
			line-height: 1.8;
		}

		.conferences-page .conference-card {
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

		.conferences-page .conference-card:hover {
			transform: translateY(-5px);
			box-shadow: 0 20px 42px rgba(23, 59, 70, .13);
		}

		.conferences-page .conference-visual {
			position: relative;
			overflow: hidden;
			aspect-ratio: 16 / 10;
			background: #dcece7;
		}

		.conferences-page .conference-visual img {
			display: block;
			width: 100%;
			height: 100%;
			object-fit: cover;
			object-position: center;
			transition: transform .35s ease;
		}

		.conferences-page .conference-card:hover .conference-visual img {
			transform: scale(1.035);
		}

		.conferences-page .conference-visual-placeholder {
			display: flex;
			align-items: center;
			justify-content: center;
			background: radial-gradient(circle at 75% 25%, rgba(255, 255, 255, .36), transparent 28%), linear-gradient(145deg, #dcece7, #b9d8ce);
			color: var(--conference-teal);
		}

		.conferences-page .conference-visual-placeholder i {
			font-size: 48px;
		}

		.conferences-page .conference-date,
		.conferences-page .conference-price,
		.conferences-page .conference-video-label {
			position: absolute;
			z-index: 1;
			display: inline-flex;
			align-items: center;
			gap: 7px;
			padding: 8px 11px;
			border-radius: 6px;
			font-size: 11px;
			font-weight: 700;
		}

		.conferences-page .conference-date {
			bottom: 14px;
			left: 14px;
			background: rgba(18, 59, 69, .9);
			color: #fff;
		}

		.conferences-page .conference-price {
			top: 14px;
			right: 14px;
			background: #fff;
			color: var(--conference-teal);
			box-shadow: 0 4px 12px rgba(0, 0, 0, .1);
		}

		.conferences-page .conference-video-label {
			top: 14px;
			left: 14px;
			border: 1px solid rgba(255, 255, 255, .45);
			background: rgba(18, 59, 69, .82);
			color: #fff;
		}

		.conferences-page .conference-content {
			display: flex;
			flex: 1;
			flex-direction: column;
			padding: 24px;
		}

		.conferences-page .conference-content h2 {
			margin: 0 0 12px;
			font-size: 21px;
			font-weight: 700;
			line-height: 1.35;
		}

		.conferences-page .conference-content h2 a {
			color: var(--conference-ink);
			transition: color .2s ease;
		}

		.conferences-page .conference-content h2 a:hover {
			color: var(--conference-teal);
		}

		.conferences-page .conference-description {
			display: -webkit-box;
			overflow: hidden;
			margin: 0 0 18px;
			color: var(--conference-muted);
			font-size: 14px;
			line-height: 1.75;
			-webkit-box-orient: vertical;
			-webkit-line-clamp: 3;
		}

		.conferences-page .conference-location {
			display: flex;
			align-items: flex-start;
			gap: 9px;
			margin: auto 0 18px;
			padding-top: 14px;
			border-top: 1px solid #edf2f0;
			color: var(--conference-muted);
			font-size: 13px;
			line-height: 1.5;
		}

		.conferences-page .conference-location i {
			padding-top: 2px;
			color: var(--conference-teal);
		}

		.conferences-page .conference-actions {
			display: flex;
			flex-wrap: wrap;
			gap: 9px;
		}

		.conferences-page .conference-action {
			display: inline-flex;
			flex: 1 1 auto;
			align-items: center;
			justify-content: center;
			gap: 8px;
			min-height: 42px;
			padding: 10px 12px;
			border: 1px solid var(--conference-teal);
			border-radius: 6px;
			color: var(--conference-teal);
			font-size: 12px;
			font-weight: 700;
			text-align: center;
			transition: color .2s ease, background .2s ease;
		}

		.conferences-page .conference-action:hover {
			background: var(--conference-mint);
			color: var(--conference-ink);
		}

		.conferences-page .conference-action-primary {
			background: var(--conference-teal);
			color: #fff;
		}

		.conferences-page .conference-action-primary:hover {
			background: var(--conference-ink);
			color: #fff;
		}

		.conferences-page .conferences-pagination {
			margin-top: 28px;
		}

		.conferences-page .conferences-empty {
			padding: 48px 24px;
			border: 1px dashed #cbded8;
			border-radius: 15px;
			background: rgba(255, 255, 255, .75);
			color: var(--conference-muted);
			text-align: center;
		}

		.conferences-page .conferences-empty i {
			display: block;
			margin-bottom: 12px;
			color: var(--conference-teal);
			font-size: 34px;
		}

		.conferences-page .conferences-empty h2 {
			margin: 0 0 8px;
			color: var(--conference-ink);
			font-size: 22px;
		}

		@media (max-width: 767px) {
			.conferences-page .breadcrumbs {
				padding: 52px 0;
			}

			.conferences-page .breadcrumbs-menu {
				float: none;
				padding-top: 22px;
				text-align: left;
			}

			.conferences-page .conferences-section {
				padding: 58px 0 68px;
			}

			.conferences-page .conferences-heading {
				margin-bottom: 26px;
			}

			.conferences-page .conference-content {
				padding: 21px;
			}
		}
	</style>

	<div class="breadcrumbs site-breadcrumbs">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-7 col-md-7 col-12">
					<div class="breadcrumbs-content">
						<h2>Conférences &amp; BBS</h2>
						<p>Découvrez les prochaines rencontres de Top Santé Fukang.</p>
					</div>
				</div>
				<div class="col-lg-5 col-md-5 col-12">
					<div class="breadcrumbs-menu">
						<ul>
							<li><a href="{{ route('home') }}">Accueil</a><i class="fa fa-angle-double-right"></i></li>
							<li class="active"><a href="{{ route('conferences') }}">Conférences &amp; BBS</a></li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>

	<section class="conferences-section">
		<div class="container">
			<div class="conferences-heading text-center">
				<span class="conferences-kicker"><i class="fa fa-microphone" aria-hidden="true"></i> Prochaines rencontres</span>
				<h1>Conférences &amp; BBS</h1>
				<p>Consultez les dates, les lieux et les informations pratiques, puis inscrivez-vous en quelques étapes.</p>
			</div>

			@if ($conferences->count())
				<div class="row">
					@foreach ($conferences as $conference)
						<div class="col-lg-4 col-md-6 col-12 mb-4">
							<article class="conference-card">
								<div class="conference-visual {{ $conference->image ? '' : 'conference-visual-placeholder' }}">
									@if ($conference->image)
										<img src="{{ asset('storage/' . $conference->image) }}" alt="{{ $conference->title }}" loading="lazy">
									@else
										<i class="fa fa-microphone" aria-hidden="true"></i>
									@endif
									@if ($conference->_date)
										<span class="conference-date"><i class="fa fa-calendar" aria-hidden="true"></i>{{ \Carbon\Carbon::parse($conference->_date)->translatedFormat('d M Y') }}</span>
									@endif
									@if ($conference->price !== null && $conference->price !== '')
										<span class="conference-price">{{ $conference->price }}</span>
									@endif
									@if ($conference->video_url)
										<span class="conference-video-label"><i class="fa fa-play-circle" aria-hidden="true"></i> Vidéo</span>
									@endif
								</div>

								<div class="conference-content">
									<h2><a href="{{ route('conference', $conference->slug) }}">{{ $conference->title }}</a></h2>
									@if ($conference->description)
										<p class="conference-description">{{ \Illuminate\Support\Str::limit($conference->description, 150) }}</p>
									@endif
									@if ($conference->location)
										<div class="conference-location"><i class="fa fa-map-marker" aria-hidden="true"></i><span>{{ $conference->location }}</span></div>
									@endif
									<div class="conference-actions">
										<a href="{{ route('conference', $conference->slug) }}" class="conference-action">
											<i class="fa fa-arrow-right" aria-hidden="true"></i> Détails
										</a>
										<a href="{{ route('inscription-conference', $conference->slug) }}" class="conference-action conference-action-primary">
											<i class="fa fa-edit" aria-hidden="true"></i> S’inscrire
										</a>
									</div>
								</div>
							</article>
						</div>
					@endforeach
				</div>

				@if ($conferences->hasPages())
					<div class="d-flex justify-content-center conferences-pagination">
						{{ $conferences->links() }}
					</div>
				@endif
			@else
				<div class="conferences-empty">
					<i class="fa fa-calendar-o" aria-hidden="true"></i>
					<h2>Aucune conférence programmée</h2>
					<p class="mb-0">Les prochaines dates seront publiées ici.</p>
				</div>
			@endif
		</div>
	</section>
</div>
