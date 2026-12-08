@php
	$eventImages = is_array($event->images) ? array_values(array_filter($event->images)) : [];
	$eventCover = $eventImages[0] ?? null;
	$eventImageUrl = $eventCover
		? asset('storage/' . $eventCover)
		: asset('assets/img/logo_sans_fond.png');
	$eventDescription = strip_tags($event->description ?? '');
	$videoUrl = trim((string) $event->video_url);
	$videoEmbedUrl = null;

	if (preg_match('~(?:youtu\.be/|youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/))([A-Za-z0-9_-]{11})~i', $videoUrl, $videoMatch)) {
		$videoEmbedUrl = 'https://www.youtube-nocookie.com/embed/' . $videoMatch[1] . '?rel=0';
	} elseif (preg_match('/^[A-Za-z0-9_-]{11}$/', $videoUrl)) {
		$videoEmbedUrl = 'https://www.youtube-nocookie.com/embed/' . $videoUrl . '?rel=0';
	} elseif (preg_match('~vimeo\.com/(?:video/)?(\d+)~i', $videoUrl, $videoMatch)) {
		$videoEmbedUrl = 'https://player.vimeo.com/video/' . $videoMatch[1];
	}
@endphp

@section('title', $event->title . ' | TOP SANTÉ FUKANG')

@section('meta_tags')
	<meta property="og:title" content="{{ $event->title }}">
	<meta property="og:description" content="{{ \Illuminate\Support\Str::limit($eventDescription, 160) }}">
	<meta property="og:image" content="{{ $eventImageUrl }}">
	<meta property="og:type" content="article">
	<meta name="twitter:title" content="{{ $event->title }}">
	<meta name="twitter:description" content="{{ \Illuminate\Support\Str::limit($eventDescription, 160) }}">
	<meta name="twitter:image" content="{{ $eventImageUrl }}">
	<meta name="twitter:card" content="summary_large_image">
@endsection

<div class="event-detail-page">
	<style>
		.event-detail-page {
			--event-ink: #173b46;
			--event-teal: #087c78;
			--event-mint: #eaf6f3;
			--event-muted: #63777c;
		}

		.event-detail-page .breadcrumbs {
			position: relative;
			overflow: hidden;
			padding: 58px 0;
			background-image: linear-gradient(110deg, rgba(18, 59, 69, .96), rgba(8, 124, 120, .82)), url('{{ asset('assets/img/footer-bg.jpg') }}') !important;
			background-position: center;
			background-size: cover;
		}

		.event-detail-page .breadcrumbs-content {
			padding-right: 20px;
		}

		.event-detail-page .breadcrumbs-content h2 {
			margin-bottom: 0;
			font-size: clamp(30px, 4vw, 42px);
			overflow-wrap: anywhere;
		}

		.event-detail-page .breadcrumbs-content h2::before {
			background: #d2a85a;
		}

		.event-detail-page .breadcrumbs-menu {
			padding-top: 40px;
		}

		.event-detail-page .event-overview {
			position: relative;
			overflow: hidden;
			padding: 78px 0;
			background: #f5f9f8;
		}

		.event-detail-page .event-overview::before {
			position: absolute;
			top: -210px;
			right: -150px;
			width: 460px;
			height: 460px;
			border: 1px solid rgba(8, 124, 120, .1);
			border-radius: 50%;
			content: "";
		}

		.event-detail-page .event-kicker {
			display: inline-flex;
			align-items: center;
			gap: 8px;
			margin-bottom: 16px;
			padding: 8px 13px;
			border: 1px solid rgba(8, 124, 120, .16);
			border-radius: 30px;
			background: var(--event-mint);
			color: var(--event-teal);
			font-size: 11px;
			font-weight: 700;
			letter-spacing: 1.3px;
			text-transform: uppercase;
		}

		.event-detail-page .event-overview h1 {
			margin: 0 0 24px;
			color: var(--event-ink);
			font-size: clamp(34px, 4.5vw, 52px);
			font-weight: 700;
			line-height: 1.15;
			overflow-wrap: anywhere;
		}

		.event-detail-page .event-actions {
			display: flex;
			flex-wrap: wrap;
			gap: 10px;
		}

		.event-detail-page .event-action {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			gap: 9px;
			min-height: 46px;
			padding: 12px 18px;
			border: 1px solid var(--event-teal);
			border-radius: 6px;
			background: var(--event-teal);
			color: #fff;
			font-size: 14px;
			font-weight: 700;
			transition: color .2s ease, background .2s ease, transform .2s ease;
		}

		.event-detail-page .event-action:hover {
			transform: translateY(-2px);
			border-color: var(--event-ink);
			background: var(--event-ink);
			color: #fff;
		}

		.event-detail-page .event-action-secondary {
			background: transparent;
			color: var(--event-teal);
		}

		.event-detail-page .event-action-secondary:hover {
			border-color: var(--event-teal);
			background: var(--event-mint);
			color: var(--event-ink);
		}

		.event-detail-page .event-cover {
			position: relative;
			overflow: hidden;
			margin-left: 20px;
			border-radius: 18px;
			background: radial-gradient(circle at 75% 22%, rgba(255, 255, 255, .3), transparent 28%), linear-gradient(145deg, #dcece7, #b9d8ce);
			box-shadow: 0 22px 48px rgba(23, 59, 70, .14);
			aspect-ratio: 4 / 3;
		}

		.event-detail-page .event-cover img {
			display: block;
			width: 100%;
			height: 100%;
			object-fit: cover;
			object-position: center;
		}

		.event-detail-page .event-cover-placeholder {
			display: flex;
			align-items: center;
			justify-content: center;
			color: var(--event-teal);
		}

		.event-detail-page .event-cover-placeholder i {
			font-size: 72px;
		}

		.event-detail-page .event-description-section {
			padding: 76px 0;
			background: #fff;
		}

		.event-detail-page .event-section-title {
			margin: 0 0 22px;
			color: var(--event-ink);
			font-size: clamp(26px, 3.2vw, 36px);
			font-weight: 700;
		}

		.event-detail-page .event-description {
			color: var(--event-muted);
			font-size: 16px;
			line-height: 1.9;
			overflow-wrap: anywhere;
		}

		.event-detail-page .event-description p {
			margin-bottom: 16px;
			color: inherit;
			line-height: inherit;
		}

		.event-detail-page .event-description ul,
		.event-detail-page .event-description ol {
			margin: 0 0 18px;
			padding-left: 22px;
		}

		.event-detail-page .event-gallery-section,
		.event-detail-page .event-video-section {
			padding: 72px 0;
			background: #f5f9f8;
		}

		.event-detail-page .event-section-heading {
			margin-bottom: 30px;
			text-align: center;
		}

		.event-detail-page .event-section-heading .event-kicker {
			margin-bottom: 12px;
		}

		.event-detail-page .event-gallery-image {
			overflow: hidden;
			border: 1px solid #e5eeeb;
			border-radius: 12px;
			background: #dcece7;
			box-shadow: 0 12px 28px rgba(23, 59, 70, .09);
			aspect-ratio: 16 / 10;
		}

		.event-detail-page .event-gallery-image img {
			display: block;
			width: 100%;
			height: 100%;
			object-fit: cover;
			object-position: center;
			transition: transform .3s ease;
		}

		.event-detail-page .event-gallery-image:hover img {
			transform: scale(1.035);
		}

		.event-detail-page .event-video {
			position: relative;
			overflow: hidden;
			border-radius: 16px;
			background: #102f37;
			box-shadow: 0 18px 42px rgba(23, 59, 70, .14);
			aspect-ratio: 16 / 9;
		}

		.event-detail-page .event-video iframe {
			position: absolute;
			inset: 0;
			width: 100%;
			height: 100%;
			border: 0;
		}

		.event-detail-page .event-video-error {
			padding: 18px;
			border-radius: 8px;
			background: #fff3f0;
			color: #8c3d2c;
		}

		@media (max-width: 767px) {
			.event-detail-page .breadcrumbs {
				padding: 48px 0;
			}

			.event-detail-page .breadcrumbs-menu {
				float: none;
				padding-top: 22px;
				text-align: left;
			}

			.event-detail-page .event-overview,
			.event-detail-page .event-description-section,
			.event-detail-page .event-gallery-section,
			.event-detail-page .event-video-section {
				padding: 56px 0;
			}

			.event-detail-page .event-cover {
				margin: 34px 0 0;
			}

			.event-detail-page .event-action {
				flex: 1 1 100%;
			}
		}
	</style>

	<div class="breadcrumbs site-breadcrumbs">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-7 col-md-7 col-12">
					<div class="breadcrumbs-content">
						<h2>{{ $event->title }}</h2>
					</div>
				</div>
				<div class="col-lg-5 col-md-5 col-12">
					<div class="breadcrumbs-menu">
						<ul>
							<li><a href="{{ route('home') }}">Accueil</a><i class="fa fa-angle-double-right"></i></li>
							<li><a href="{{ route('evenements') }}">Événements</a><i class="fa fa-angle-double-right"></i></li>
							<li class="active"><a href="{{ route('evenement', $event->slug) }}">Détails</a></li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>

	<section class="event-overview">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-7 col-12">
					<span class="event-kicker"><i class="fa fa-calendar-check-o" aria-hidden="true"></i> Événement Top Santé Fukang</span>
					<h1>{{ $event->title }}</h1>
					<div class="event-actions">
						<a href="{{ route('evenements') }}" class="event-action"><i class="fa fa-arrow-left" aria-hidden="true"></i> Tous les événements</a>
						<button type="button" class="event-action event-action-secondary" id="shareBtn" data-title="{{ $event->title }}" data-url="{{ url()->current() }}">
							<i class="fa fa-share-alt" aria-hidden="true"></i> Partager
						</button>
					</div>
				</div>
				<div class="col-lg-5 col-12">
					<div class="event-cover {{ $eventCover ? '' : 'event-cover-placeholder' }}">
						@if ($eventCover)
							<img src="{{ $eventImageUrl }}" alt="{{ $event->title }}" fetchpriority="high">
						@else
							<i class="fa fa-calendar" aria-hidden="true"></i>
						@endif
					</div>
				</div>
			</div>
		</div>
	</section>

	@if ($event->description)
		<section class="event-description-section">
			<div class="container">
				<div class="row">
					<div class="col-lg-8 offset-lg-2 col-12">
						<h2 class="event-section-title">À propos de cet événement</h2>
						<div class="event-description">{!! $event->description !!}</div>
					</div>
				</div>
			</div>
		</section>
	@endif

	@if (count($eventImages) > 1)
		<section class="event-gallery-section">
			<div class="container">
				<div class="event-section-heading">
					<span class="event-kicker"><i class="fa fa-picture-o" aria-hidden="true"></i> Retour en images</span>
					<h2 class="event-section-title">Galerie de l’événement</h2>
				</div>
				<div class="row">
					@foreach ($eventImages as $index => $image)
						@if ($index > 0)
							<div class="col-lg-6 col-md-6 col-12 mb-4">
								<div class="event-gallery-image">
									<img src="{{ asset('storage/' . $image) }}" alt="{{ $event->title }} — photo {{ $index + 1 }}" loading="lazy">
								</div>
							</div>
						@endif
					@endforeach
				</div>
			</div>
		</section>
	@endif

	@if ($videoUrl)
		<section class="event-video-section">
			<div class="container">
				<div class="row">
					<div class="col-lg-8 offset-lg-2 col-12">
						<div class="event-section-heading">
							<span class="event-kicker"><i class="fa fa-play-circle" aria-hidden="true"></i> À voir</span>
							<h2 class="event-section-title">Vidéo de l’événement</h2>
						</div>
						@if ($videoEmbedUrl)
							<div class="event-video">
								<iframe
									src="{{ $videoEmbedUrl }}"
									title="Vidéo de {{ $event->title }}"
									allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
									referrerpolicy="strict-origin-when-cross-origin"
									allowfullscreen
									loading="lazy">
								</iframe>
							</div>
						@else
							<p class="event-video-error" role="status">Le lien vidéo fourni n’est pas reconnu comme une vidéo YouTube ou Vimeo.</p>
						@endif
					</div>
				</div>
			</div>
		</section>
	@endif
</div>

<script>
	const eventShareButton = document.getElementById('shareBtn');

	if (eventShareButton) {
		eventShareButton.addEventListener('click', async function () {
			const title = this.dataset.title;
			const url = this.dataset.url;

			if (navigator.share) {
				try {
					await navigator.share({ title, url });
				} catch (error) {
					if (error.name !== 'AbortError') {
						window.alert('Le partage a échoué. Vous pouvez copier ce lien : ' + url);
					}
				}
				return;
			}

			window.prompt('Copiez le lien de cet événement :', url);
		});
	}
</script>
