<div class="events-page">
	<style>
		.events-page {
			--event-ink: #173b46;
			--event-teal: #087c78;
			--event-mint: #eaf6f3;
			--event-muted: #63777c;
		}

		.events-page .breadcrumbs {
			position: relative;
			overflow: hidden;
			padding: 72px 0;
			background-image: linear-gradient(110deg, rgba(18, 59, 69, .96), rgba(8, 124, 120, .82)), url('{{ asset('assets/img/footer-bg.jpg') }}') !important;
			background-position: center;
			background-size: cover;
		}

		.events-page .breadcrumbs-content {
			padding-right: 20px;
		}

		.events-page .breadcrumbs-content h2 {
			margin-bottom: 12px;
			font-size: clamp(32px, 4vw, 46px);
		}

		.events-page .breadcrumbs-content h2::before {
			background: #d2a85a;
		}

		.events-page .breadcrumbs-menu {
			padding-top: 40px;
		}

		.events-page .events-section {
			position: relative;
			overflow: hidden;
			padding: 78px 0 90px;
			background: #f5f9f8;
		}

		.events-page .events-section::before {
			position: absolute;
			top: -210px;
			right: -150px;
			width: 460px;
			height: 460px;
			border: 1px solid rgba(8, 124, 120, .1);
			border-radius: 50%;
			content: "";
		}

		.events-page .events-heading {
			margin-bottom: 38px;
		}

		.events-page .events-kicker {
			display: inline-flex;
			align-items: center;
			gap: 8px;
			margin-bottom: 14px;
			padding: 8px 13px;
			border: 1px solid rgba(8, 124, 120, .16);
			border-radius: 30px;
			background: var(--event-mint);
			color: var(--event-teal);
			font-size: 11px;
			font-weight: 700;
			letter-spacing: 1.4px;
			text-transform: uppercase;
		}

		.events-page .events-heading h1 {
			margin: 0 0 12px;
			color: var(--event-ink);
			font-size: clamp(30px, 3.8vw, 42px);
			font-weight: 700;
		}

		.events-page .events-heading p {
			max-width: 650px;
			margin: 0 auto;
			color: var(--event-muted);
			font-size: 16px;
			line-height: 1.8;
		}

		.events-page .event-card {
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

		.events-page .event-card:hover {
			transform: translateY(-5px);
			box-shadow: 0 20px 42px rgba(23, 59, 70, .13);
		}

		.events-page .event-visual {
			position: relative;
			overflow: hidden;
			aspect-ratio: 16 / 10;
			background: #dcece7;
		}

		.events-page .event-visual img {
			display: block;
			width: 100%;
			height: 100%;
			object-fit: cover;
			object-position: center;
			transition: transform .35s ease;
		}

		.events-page .event-card:hover .event-visual img {
			transform: scale(1.035);
		}

		.events-page .event-visual::after {
			position: absolute;
			inset: 42% 0 0;
			background: linear-gradient(transparent, rgba(12, 42, 49, .24));
			content: "";
			pointer-events: none;
		}

		.events-page .event-visual-placeholder {
			display: flex;
			align-items: center;
			justify-content: center;
			background: radial-gradient(circle at 75% 25%, rgba(255, 255, 255, .36), transparent 28%), linear-gradient(145deg, #dcece7, #b9d8ce);
			color: var(--event-teal);
		}

		.events-page .event-visual-placeholder i {
			font-size: 48px;
		}

		.events-page .event-index {
			position: absolute;
			top: 15px;
			left: 15px;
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

		.events-page .event-media-label {
			position: absolute;
			right: 15px;
			bottom: 14px;
			z-index: 1;
			display: inline-flex;
			align-items: center;
			gap: 6px;
			padding: 7px 10px;
			border-radius: 30px;
			background: rgba(255, 255, 255, .92);
			color: var(--event-teal);
			font-size: 11px;
			font-weight: 700;
		}

		.events-page .event-content {
			display: flex;
			flex: 1;
			flex-direction: column;
			padding: 24px;
		}

		.events-page .event-content h2 {
			margin: 0 0 12px;
			font-size: 21px;
			font-weight: 700;
			line-height: 1.35;
		}

		.events-page .event-content h2 a {
			color: var(--event-ink);
			transition: color .2s ease;
		}

		.events-page .event-content h2 a:hover {
			color: var(--event-teal);
		}

		.events-page .event-description {
			display: -webkit-box;
			overflow: hidden;
			margin: 0 0 20px;
			color: var(--event-muted);
			font-size: 14px;
			line-height: 1.75;
			-webkit-box-orient: vertical;
			-webkit-line-clamp: 3;
		}

		.events-page .event-link {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			gap: 8px;
			align-self: flex-start;
			min-height: 42px;
			margin-top: auto;
			padding: 10px 15px;
			border: 1px solid var(--event-teal);
			border-radius: 6px;
			background: var(--event-teal);
			color: #fff;
			font-size: 13px;
			font-weight: 700;
			transition: background .2s ease, transform .2s ease;
		}

		.events-page .event-link:hover {
			transform: translateY(-2px);
			background: var(--event-ink);
			border-color: var(--event-ink);
			color: #fff;
		}

		.events-page .events-pagination {
			margin-top: 28px;
		}

		.events-page .events-empty {
			padding: 48px 24px;
			border: 1px dashed #cbded8;
			border-radius: 15px;
			background: rgba(255, 255, 255, .75);
			color: var(--event-muted);
			text-align: center;
		}

		.events-page .events-empty i {
			display: block;
			margin-bottom: 12px;
			color: var(--event-teal);
			font-size: 34px;
		}

		.events-page .events-empty h2 {
			margin: 0 0 8px;
			color: var(--event-ink);
			font-size: 22px;
		}

		@media (max-width: 767px) {
			.events-page .breadcrumbs {
				padding: 52px 0;
			}

			.events-page .breadcrumbs-menu {
				float: none;
				padding-top: 22px;
				text-align: left;
			}

			.events-page .events-section {
				padding: 58px 0 68px;
			}

			.events-page .events-heading {
				margin-bottom: 26px;
			}

			.events-page .event-content {
				padding: 21px;
			}
		}
	</style>

	<div class="breadcrumbs site-breadcrumbs">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-7 col-md-7 col-12">
					<div class="breadcrumbs-content">
						<h2>Revivez nos événements</h2>
						<p>Les moments forts de Top Santé Fukang.</p>
					</div>
				</div>
				<div class="col-lg-5 col-md-5 col-12">
					<div class="breadcrumbs-menu">
						<ul>
							<li><a href="{{ route('home') }}">Accueil</a><i class="fa fa-angle-double-right"></i></li>
							<li class="active"><a href="{{ route('evenements') }}">Événements</a></li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>

	<section class="events-section">
		<div class="container">
			<div class="events-heading text-center">
				<span class="events-kicker"><i class="fa fa-calendar-check-o" aria-hidden="true"></i> En images et en récits</span>
				<h1>Revivez nos événements</h1>
				<p>Retrouvez les activités et les rencontres partagées avec notre communauté.</p>
			</div>

			@if ($events->count())
				<div class="row">
					@foreach ($events as $event)
						@php
							$eventCover = $event->images[0] ?? null;
							$eventImageCount = is_array($event->images) ? count($event->images) : 0;
							$eventDescription = \Illuminate\Support\Str::limit(strip_tags($event->description ?? ''), 150);
						@endphp
						<div class="col-lg-4 col-md-6 col-12 mb-4">
							<article class="event-card">
								@if ($eventCover)
									<div class="event-visual">
										<img src="{{ asset('storage/' . $eventCover) }}" alt="{{ $event->title }}" loading="lazy">
										<span class="event-index">{{ str_pad($events->firstItem() + $loop->index, 2, '0', STR_PAD_LEFT) }}</span>
										@if ($event->video_url)
											<span class="event-media-label"><i class="fa fa-play-circle" aria-hidden="true"></i> Vidéo</span>
										@elseif ($eventImageCount > 1)
											<span class="event-media-label"><i class="fa fa-picture-o" aria-hidden="true"></i> {{ $eventImageCount }} photos</span>
										@endif
									</div>
								@else
									<div class="event-visual event-visual-placeholder">
										<i class="fa fa-calendar" aria-hidden="true"></i>
										<span class="event-index">{{ str_pad($events->firstItem() + $loop->index, 2, '0', STR_PAD_LEFT) }}</span>
										@if ($event->video_url)
											<span class="event-media-label"><i class="fa fa-play-circle" aria-hidden="true"></i> Vidéo</span>
										@endif
									</div>
								@endif

								<div class="event-content">
									<h2><a href="{{ route('evenement', $event->slug) }}">{{ $event->title }}</a></h2>
									@if ($eventDescription)
										<p class="event-description">{{ $eventDescription }}</p>
									@endif
									<a href="{{ route('evenement', $event->slug) }}" class="event-link">
										Découvrir l’événement <i class="fa fa-arrow-right" aria-hidden="true"></i>
									</a>
								</div>
							</article>
						</div>
					@endforeach
				</div>

				@if ($events->hasPages())
					<div class="d-flex justify-content-center events-pagination">
						{{ $events->links() }}
					</div>
				@endif
			@else
				<div class="events-empty">
					<i class="fa fa-calendar-o" aria-hidden="true"></i>
					<h2>Aucun événement disponible</h2>
					<p class="mb-0">Les prochains événements seront publiés ici.</p>
				</div>
			@endif
		</div>
	</section>
</div>
