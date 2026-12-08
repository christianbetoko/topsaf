@php
	$videoUrl = trim((string) $formation->video_url);
	$videoEmbedUrl = null;
	$formationImage = $formation->image
		? asset('storage/' . $formation->image)
		: asset('assets/img/logo_sans_fond.png');

	if (preg_match('~(?:youtu\.be/|youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/))([A-Za-z0-9_-]{11})~i', $videoUrl, $videoMatch)) {
		$videoEmbedUrl = 'https://www.youtube-nocookie.com/embed/' . $videoMatch[1] . '?rel=0';
	} elseif (preg_match('/^[A-Za-z0-9_-]{11}$/', $videoUrl)) {
		$videoEmbedUrl = 'https://www.youtube-nocookie.com/embed/' . $videoUrl . '?rel=0';
	} elseif (preg_match('~vimeo\.com/(?:video/)?(\d+)~i', $videoUrl, $videoMatch)) {
		$videoEmbedUrl = 'https://player.vimeo.com/video/' . $videoMatch[1];
	}
@endphp

@section('title', $formation->title . ' | TOP SANTÉ FUKANG')

@section('meta_tags')
	<meta property="og:title" content="{{ $formation->title }}">
	<meta property="og:description" content="{{ \Illuminate\Support\Str::limit($formation->description ?? '', 160) }}">
	<meta property="og:image" content="{{ $formationImage }}">
	<meta property="og:type" content="article">
	<meta name="twitter:title" content="{{ $formation->title }}">
	<meta name="twitter:description" content="{{ \Illuminate\Support\Str::limit($formation->description ?? '', 160) }}">
	<meta name="twitter:image" content="{{ $formationImage }}">
	<meta name="twitter:card" content="summary_large_image">
@endsection

<div class="formation-detail-page">
	<style>
		.formation-detail-page {
			--detail-ink: #173b46;
			--detail-teal: #087c78;
			--detail-mint: #eaf6f3;
			--detail-muted: #63777c;
		}

		.formation-detail-page .breadcrumbs {
			position: relative;
			overflow: hidden;
			padding: 58px 0;
			background-image: linear-gradient(110deg, rgba(18, 59, 69, .96), rgba(8, 124, 120, .82)), url('{{ asset('assets/img/footer-bg.jpg') }}') !important;
			background-position: center;
			background-size: cover;
		}

		.formation-detail-page .breadcrumbs-content {
			padding-right: 20px;
		}

		.formation-detail-page .breadcrumbs-content h2 {
			margin-bottom: 0;
			font-size: clamp(30px, 4vw, 42px);
			overflow-wrap: anywhere;
		}

		.formation-detail-page .breadcrumbs-content h2::before {
			background: #d2a85a;
		}

		.formation-detail-page .breadcrumbs-menu {
			padding-top: 40px;
		}

		.formation-detail-page .formation-overview {
			position: relative;
			overflow: hidden;
			padding: 78px 0;
			background: #f5f9f8;
		}

		.formation-detail-page .formation-overview::before {
			position: absolute;
			top: -210px;
			right: -150px;
			width: 460px;
			height: 460px;
			border: 1px solid rgba(8, 124, 120, .1);
			border-radius: 50%;
			content: "";
		}

		.formation-detail-page .formation-kicker {
			display: inline-flex;
			align-items: center;
			gap: 8px;
			margin-bottom: 16px;
			padding: 8px 13px;
			border: 1px solid rgba(8, 124, 120, .16);
			border-radius: 30px;
			background: var(--detail-mint);
			color: var(--detail-teal);
			font-size: 11px;
			font-weight: 700;
			letter-spacing: 1.3px;
			text-transform: uppercase;
		}

		.formation-detail-page .formation-overview h1 {
			margin: 0 0 14px;
			color: var(--detail-ink);
			font-size: clamp(34px, 4.5vw, 52px);
			font-weight: 700;
			line-height: 1.15;
			overflow-wrap: anywhere;
		}

		.formation-detail-page .formation-subtitle {
			margin: 0 0 26px;
			color: var(--detail-muted);
			font-size: 17px;
			line-height: 1.7;
		}

		.formation-detail-page .formation-facts {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
			gap: 12px;
			margin: 0 0 28px;
		}

		.formation-detail-page .formation-fact {
			display: flex;
			align-items: center;
			gap: 11px;
			min-height: 58px;
			padding: 11px 13px;
			border: 1px solid #e5eeeb;
			border-radius: 9px;
			background: #fff;
		}

		.formation-detail-page .formation-fact i {
			display: flex;
			flex: 0 0 34px;
			align-items: center;
			justify-content: center;
			width: 34px;
			height: 34px;
			border-radius: 9px;
			background: var(--detail-mint);
			color: var(--detail-teal);
		}

		.formation-detail-page .formation-fact span {
			color: var(--detail-ink);
			font-size: 13px;
			font-weight: 600;
			line-height: 1.5;
		}

		.formation-detail-page .formation-actions {
			display: flex;
			flex-wrap: wrap;
			gap: 10px;
		}

		.formation-detail-page .formation-action {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			gap: 9px;
			min-height: 46px;
			padding: 12px 18px;
			border: 1px solid var(--detail-teal);
			border-radius: 6px;
			color: var(--detail-teal);
			font-size: 14px;
			font-weight: 700;
			transition: color .2s ease, background .2s ease, transform .2s ease;
		}

		.formation-detail-page .formation-action:hover {
			transform: translateY(-2px);
			background: var(--detail-mint);
			color: var(--detail-ink);
		}

		.formation-detail-page .formation-action-primary {
			background: var(--detail-teal);
			color: #fff;
		}

		.formation-detail-page .formation-action-primary:hover {
			background: var(--detail-ink);
			color: #fff;
		}

		.formation-detail-page .formation-visual {
			position: relative;
			overflow: hidden;
			margin-left: 20px;
			border-radius: 18px;
			background: radial-gradient(circle at 75% 22%, rgba(255, 255, 255, .3), transparent 28%), linear-gradient(145deg, #dcece7, #b9d8ce);
			box-shadow: 0 22px 48px rgba(23, 59, 70, .14);
			aspect-ratio: 4 / 3;
		}

		.formation-detail-page .formation-visual img {
			display: block;
			width: 100%;
			height: 100%;
			object-fit: cover;
			object-position: center;
		}

		.formation-detail-page .formation-visual-placeholder {
			display: flex;
			align-items: center;
			justify-content: center;
			color: var(--detail-teal);
		}

		.formation-detail-page .formation-visual-placeholder i {
			font-size: 72px;
		}

		.formation-detail-page .formation-price {
			position: absolute;
			right: 16px;
			bottom: 16px;
			padding: 10px 14px;
			border: 1px solid rgba(255, 255, 255, .6);
			border-radius: 7px;
			background: rgba(18, 59, 69, .88);
			color: #fff;
			font-size: 16px;
			font-weight: 700;
			backdrop-filter: blur(6px);
		}

		.formation-detail-page .formation-body {
			padding: 76px 0;
			background: #fff;
		}

		.formation-detail-page .formation-copy {
			color: var(--detail-muted);
			font-size: 16px;
			line-height: 1.9;
		}

		.formation-detail-page .formation-copy p {
			margin-bottom: 16px;
			color: inherit;
			line-height: inherit;
		}

		.formation-detail-page .formation-copy p:last-child {
			margin-bottom: 0;
		}

		.formation-detail-page .formation-section-title {
			margin-bottom: 22px;
			color: var(--detail-ink);
			font-size: clamp(26px, 3.2vw, 36px);
			font-weight: 700;
		}

		.formation-detail-page .formation-video-section {
			padding: 70px 0;
			background: #f5f9f8;
		}

		.formation-detail-page .formation-video {
			position: relative;
			overflow: hidden;
			border-radius: 16px;
			background: #102f37;
			box-shadow: 0 18px 42px rgba(23, 59, 70, .14);
			aspect-ratio: 16 / 9;
		}

		.formation-detail-page .formation-video iframe {
			position: absolute;
			inset: 0;
			width: 100%;
			height: 100%;
			border: 0;
		}

		.formation-detail-page .formation-video-error {
			padding: 18px;
			border-radius: 8px;
			background: #fff3f0;
			color: #8c3d2c;
		}

		@media (max-width: 767px) {
			.formation-detail-page .breadcrumbs {
				padding: 48px 0;
			}

			.formation-detail-page .breadcrumbs-menu {
				float: none;
				padding-top: 22px;
				text-align: left;
			}

			.formation-detail-page .formation-overview,
			.formation-detail-page .formation-body,
			.formation-detail-page .formation-video-section {
				padding: 56px 0;
			}

			.formation-detail-page .formation-visual {
				margin: 34px 0 0;
			}

			.formation-detail-page .formation-facts {
				grid-template-columns: 1fr;
			}

			.formation-detail-page .formation-action {
				flex: 1 1 100%;
			}
		}
	</style>

	<div class="breadcrumbs site-breadcrumbs">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-7 col-md-7 col-12">
					<div class="breadcrumbs-content">
						<h2>{{ $formation->title }}</h2>
					</div>
				</div>
				<div class="col-lg-5 col-md-5 col-12">
					<div class="breadcrumbs-menu">
						<ul>
							<li><a href="{{ route('home') }}">Accueil</a><i class="fa fa-angle-double-right"></i></li>
							<li><a href="{{ route('formations') }}">Formations</a><i class="fa fa-angle-double-right"></i></li>
							<li class="active"><a href="{{ route('formation', $formation->slug) }}">Détails</a></li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>

	<section class="formation-overview">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-7 col-12">
					<span class="formation-kicker"><i class="fa fa-graduation-cap" aria-hidden="true"></i> Programme de formation</span>
					<h1>{{ $formation->title }}</h1>
					@if ($formation->subtitle)
						<p class="formation-subtitle">{{ $formation->subtitle }}</p>
					@endif

					@if ($formation->instructor || $formation->start_date || $formation->end_date || $formation->duration || $formation->location || $formation->code)
						<div class="formation-facts">
							@if ($formation->instructor)
								<div class="formation-fact"><i class="fa fa-user" aria-hidden="true"></i><span>{{ $formation->instructor }}</span></div>
							@endif
							@if ($formation->start_date)
								<div class="formation-fact">
									<i class="fa fa-calendar" aria-hidden="true"></i>
									<span>
										{{ \Carbon\Carbon::parse($formation->start_date)->format('d/m/Y') }}
										@if ($formation->end_date)
											– {{ \Carbon\Carbon::parse($formation->end_date)->format('d/m/Y') }}
										@endif
									</span>
								</div>
							@elseif ($formation->end_date)
								<div class="formation-fact"><i class="fa fa-calendar" aria-hidden="true"></i><span>Fin : {{ \Carbon\Carbon::parse($formation->end_date)->format('d/m/Y') }}</span></div>
							@endif
							@if ($formation->duration)
								<div class="formation-fact"><i class="fa fa-clock-o" aria-hidden="true"></i><span>{{ $formation->duration }}</span></div>
							@endif
							@if ($formation->location)
								<div class="formation-fact"><i class="fa fa-map-marker" aria-hidden="true"></i><span>{{ $formation->location }}</span></div>
							@endif
							@if ($formation->code)
								<div class="formation-fact"><i class="fa fa-tag" aria-hidden="true"></i><span>{{ $formation->code }}</span></div>
							@endif
						</div>
					@endif

					<div class="formation-actions">
						<a href="{{ route('inscription-formation', $formation->slug) }}" class="formation-action formation-action-primary">
							<i class="fa fa-edit" aria-hidden="true"></i> S’inscrire
						</a>
						<button type="button" class="formation-action" id="shareBtn" data-title="{{ $formation->title }}" data-url="{{ url()->current() }}">
							<i class="fa fa-share-alt" aria-hidden="true"></i> Partager
						</button>
					</div>
				</div>

				<div class="col-lg-5 col-12">
					<div class="formation-visual {{ $formation->image ? '' : 'formation-visual-placeholder' }}">
						@if ($formation->image)
							<img src="{{ $formationImage }}" alt="{{ $formation->title }}">
						@else
							<i class="fa fa-graduation-cap" aria-hidden="true"></i>
						@endif
						@if ($formation->price !== null && $formation->price !== '')
							<span class="formation-price">{{ $formation->price }}</span>
						@endif
					</div>
				</div>
			</div>
		</div>
	</section>

	@if ($formation->description)
		<section class="formation-body">
			<div class="container">
				<div class="row">
					<div class="col-lg-8 offset-lg-2 col-12">
						<h2 class="formation-section-title">À propos de cette formation</h2>
						<div class="formation-copy">{!! nl2br(e($formation->description)) !!}</div>
					</div>
				</div>
			</div>
		</section>
	@endif

	@if ($videoUrl)
		<section class="formation-video-section">
			<div class="container">
				<div class="row">
					<div class="col-lg-8 offset-lg-2 col-12">
						<h2 class="formation-section-title text-center">Présentation vidéo</h2>
						@if ($videoEmbedUrl)
							<div class="formation-video">
								<iframe
									src="{{ $videoEmbedUrl }}"
									title="Présentation de {{ $formation->title }}"
									allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
									referrerpolicy="strict-origin-when-cross-origin"
									allowfullscreen
									loading="lazy">
								</iframe>
							</div>
						@else
							<p class="formation-video-error" role="status">Le lien vidéo fourni n’est pas reconnu comme une vidéo YouTube ou Vimeo.</p>
						@endif
					</div>
				</div>
			</div>
		</section>
	@endif
</div>

<script>
	const shareButton = document.getElementById('shareBtn');

	if (shareButton) {
		shareButton.addEventListener('click', async function () {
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

			window.prompt('Copiez le lien de cette formation :', url);
		});
	}
</script>
