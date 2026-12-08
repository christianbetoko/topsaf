<div class="testimonials-page">
	<style>
		.testimonials-page {
			--testimonial-ink: #173b46;
			--testimonial-teal: #087c78;
			--testimonial-mint: #eaf6f3;
			--testimonial-muted: #63777c;
		}

		.testimonials-page .breadcrumbs {
			position: relative;
			overflow: hidden;
			padding: 72px 0;
			background-image: linear-gradient(110deg, rgba(18, 59, 69, .96), rgba(8, 124, 120, .82)), url('{{ asset('assets/img/footer-bg.jpg') }}') !important;
			background-position: center;
			background-size: cover;
		}

		.testimonials-page .breadcrumbs-content {
			padding-right: 20px;
		}

		.testimonials-page .breadcrumbs-content h2 {
			margin-bottom: 12px;
			font-size: clamp(32px, 4vw, 46px);
		}

		.testimonials-page .breadcrumbs-content h2::before {
			background: #d2a85a;
		}

		.testimonials-page .breadcrumbs-menu {
			padding-top: 40px;
		}

		.testimonials-page .testimonials-section {
			position: relative;
			overflow: hidden;
			padding: 76px 0 90px;
			background: #f5f9f8;
		}

		.testimonials-page .testimonials-section::before {
			position: absolute;
			top: -210px;
			right: -150px;
			width: 460px;
			height: 460px;
			border: 1px solid rgba(8, 124, 120, .1);
			border-radius: 50%;
			content: "";
		}

		.testimonials-page .testimonials-heading {
			margin-bottom: 38px;
		}

		.testimonials-page .testimonials-kicker {
			display: inline-flex;
			align-items: center;
			gap: 8px;
			margin-bottom: 14px;
			padding: 8px 13px;
			border: 1px solid rgba(8, 124, 120, .16);
			border-radius: 30px;
			background: var(--testimonial-mint);
			color: var(--testimonial-teal);
			font-size: 11px;
			font-weight: 700;
			letter-spacing: 1.4px;
			text-transform: uppercase;
		}

		.testimonials-page .testimonials-heading h1 {
			margin: 0 0 12px;
			color: var(--testimonial-ink);
			font-size: clamp(30px, 3.8vw, 42px);
			font-weight: 700;
		}

		.testimonials-page .testimonials-heading p {
			max-width: 650px;
			margin: 0 auto;
			color: var(--testimonial-muted);
			font-size: 16px;
			line-height: 1.8;
		}

		.testimonials-page .testimonial-grid {
			margin-right: -12px;
			margin-left: -12px;
		}

		.testimonials-page .testimonial-column {
			display: flex;
			padding: 12px;
		}

		.testimonials-page .testimonial-card {
			position: relative;
			width: 100%;
			overflow: hidden;
			border: 1px solid #e5eeeb !important;
			border-radius: 15px;
			background: #fff;
			box-shadow: 0 14px 36px rgba(23, 59, 70, .07);
			transition: transform .2s ease, box-shadow .2s ease;
		}

		.testimonials-page .testimonial-card:hover {
			transform: translateY(-5px);
			box-shadow: 0 20px 42px rgba(23, 59, 70, .13);
		}

		.testimonials-page .testimonial-card::before {
			position: absolute;
			top: 20px;
			right: 22px;
			color: rgba(8, 124, 120, .1);
			content: "\f10d";
			font-family: FontAwesome;
			font-size: 42px;
		}

		.testimonials-page .testimonial-card .card-body {
			display: flex;
			flex-direction: column;
			padding: 26px;
		}

		.testimonials-page .testimonial-person {
			display: flex;
			align-items: center;
			gap: 14px;
			margin-bottom: 22px;
			padding-right: 38px;
		}

		.testimonials-page .testimonial-avatar {
			display: flex;
			flex: 0 0 62px;
			align-items: center;
			justify-content: center;
			width: 62px;
			height: 62px;
			overflow: hidden;
			border: 3px solid #fff;
			border-radius: 50%;
			background: var(--testimonial-mint);
			box-shadow: 0 0 0 1px rgba(8, 124, 120, .25);
			color: var(--testimonial-teal);
			font-size: 23px;
		}

		.testimonials-page .testimonial-avatar img {
			width: 100%;
			height: 100%;
			object-fit: cover;
			object-position: center;
		}

		.testimonials-page .testimonial-person h3 {
			margin: 0 0 4px;
			color: var(--testimonial-ink);
			font-size: 16px;
			font-weight: 700;
		}

		.testimonials-page .testimonial-person p {
			margin: 0;
			color: var(--testimonial-muted);
			font-size: 12px;
			line-height: 1.5;
		}

		.testimonials-page .testimonial-quote {
			flex-grow: 1;
			margin: 0 0 22px;
			color: #4b6268;
			font-size: 15px;
			font-style: italic;
			line-height: 1.8;
			overflow-wrap: anywhere;
		}

		.testimonials-page .testimonial-video {
			position: relative;
			overflow: hidden;
			margin: 0 0 20px;
			border-radius: 10px;
			background: #102f37;
			aspect-ratio: 16 / 9;
		}

		.testimonials-page .testimonial-video iframe {
			position: absolute;
			inset: 0;
			width: 100%;
			height: 100%;
			border: 0;
		}

		.testimonials-page .testimonial-links {
			display: flex;
			flex-wrap: wrap;
			gap: 8px;
			padding-top: 16px;
			border-top: 1px solid #edf2f0;
		}

		.testimonials-page .testimonial-links a {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			width: 34px;
			height: 34px;
			border: 1px solid #e5eeeb;
			border-radius: 50%;
			background: #f5f9f8;
			color: var(--testimonial-teal);
			transition: color .2s ease, background .2s ease, border-color .2s ease;
		}

		.testimonials-page .testimonial-links a:hover {
			border-color: var(--testimonial-teal);
			background: var(--testimonial-teal);
			color: #fff;
		}

		.testimonials-page .testimonials-pagination {
			margin-top: 28px;
		}

		.testimonials-page .testimonials-empty {
			padding: 48px 24px;
			border: 1px dashed #cbded8;
			border-radius: 15px;
			background: rgba(255, 255, 255, .75);
			color: var(--testimonial-muted);
			text-align: center;
		}

		.testimonials-page .testimonials-empty i {
			display: block;
			margin-bottom: 12px;
			color: var(--testimonial-teal);
			font-size: 34px;
		}

		.testimonials-page .testimonials-empty h2 {
			margin: 0 0 8px;
			color: var(--testimonial-ink);
			font-size: 22px;
		}

		@media (max-width: 767px) {
			.testimonials-page .breadcrumbs {
				padding: 52px 0;
			}

			.testimonials-page .breadcrumbs-menu {
				float: none;
				padding-top: 22px;
				text-align: left;
			}

			.testimonials-page .testimonials-section {
				padding: 58px 0 68px;
			}

			.testimonials-page .testimonials-heading {
				margin-bottom: 26px;
			}

			.testimonials-page .testimonial-card .card-body {
				padding: 22px;
			}
		}
	</style>

	<div class="breadcrumbs site-breadcrumbs">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-7 col-md-7 col-12">
					<div class="breadcrumbs-content">
						<h2>Nos témoignages</h2>
						<p>Les expériences partagées par nos clients et partenaires.</p>
					</div>
				</div>
				<div class="col-lg-5 col-md-5 col-12">
					<div class="breadcrumbs-menu">
						<ul>
							<li><a href="{{ route('home') }}">Accueil</a><i class="fa fa-angle-double-right"></i></li>
							<li class="active"><a href="{{ route('testimolnials') }}">Témoignages</a></li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>

	<section class="testimonials-section">
		<div class="container">
			<div class="testimonials-heading text-center">
				<span class="testimonials-kicker"><i class="fa fa-comments-o" aria-hidden="true"></i> Ils témoignent</span>
				<h1>Des expériences partagées</h1>
				<p>Découvrez les retours de celles et ceux qui ont participé à nos activités.</p>
			</div>

			@if ($temoignages->count())
				<div class="row testimonial-grid">
					@foreach ($temoignages as $temoignage)
						@php
							$youtubeValue = trim((string) $temoignage->youtube_url);
							$videoId = $youtubeValue;
							if (preg_match('~(?:youtu\.be/|youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/))([A-Za-z0-9_-]{11})~i', $youtubeValue, $videoMatch)) {
								$videoId = $videoMatch[1];
							}
							$hasVideo = preg_match('/^[A-Za-z0-9_-]{11}$/', $videoId) === 1;
						@endphp
						<div class="col-lg-4 col-md-6 col-12 testimonial-column">
							<article class="card testimonial-card">
								<div class="card-body">
									<div class="testimonial-person">
										<div class="testimonial-avatar">
											@if ($temoignage->image)
												<img src="{{ asset('storage/' . $temoignage->image) }}" alt="{{ $temoignage->name }}" loading="lazy">
											@else
												<i class="fa fa-user" aria-hidden="true"></i>
											@endif
										</div>
										<div>
											<h3>{{ $temoignage->name }}</h3>
											@if ($temoignage->job || $temoignage->company)
												<p>{{ $temoignage->job }}@if($temoignage->job && $temoignage->company) · @endif{{ $temoignage->company }}</p>
											@endif
										</div>
									</div>

									<blockquote class="testimonial-quote">“{{ $temoignage->content }}”</blockquote>

									@if ($hasVideo)
										<div class="testimonial-video">
											<iframe
												src="https://www.youtube-nocookie.com/embed/{{ $videoId }}?rel=0"
												title="Témoignage vidéo de {{ $temoignage->name }}"
												allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
												allowfullscreen
												loading="lazy">
											</iframe>
										</div>
									@endif

									<div class="testimonial-links">
										@if ($temoignage->facebook)<a href="{{ $temoignage->facebook }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook de {{ $temoignage->name }}"><i class="fa fa-facebook"></i></a>@endif
										@if ($temoignage->twitter)<a href="{{ $temoignage->twitter }}" target="_blank" rel="noopener noreferrer" aria-label="X ou Twitter de {{ $temoignage->name }}"><i class="fa fa-twitter"></i></a>@endif
										@if ($temoignage->linkedin)<a href="{{ $temoignage->linkedin }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn de {{ $temoignage->name }}"><i class="fa fa-linkedin"></i></a>@endif
										@if ($temoignage->instagram)<a href="{{ $temoignage->instagram }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram de {{ $temoignage->name }}"><i class="fa fa-instagram"></i></a>@endif
										@if ($temoignage->tiktok)<a href="{{ $temoignage->tiktok }}" target="_blank" rel="noopener noreferrer" aria-label="TikTok de {{ $temoignage->name }}"><i class="fa fa-music"></i></a>@endif
										@if ($temoignage->youtube)<a href="{{ $temoignage->youtube }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube de {{ $temoignage->name }}"><i class="fa fa-youtube"></i></a>@endif
										@if ($temoignage->website)<a href="{{ $temoignage->website }}" target="_blank" rel="noopener noreferrer" aria-label="Site web de {{ $temoignage->name }}"><i class="fa fa-globe"></i></a>@endif
									</div>
								</div>
							</article>
						</div>
					@endforeach
				</div>

				<div class="d-flex justify-content-center testimonials-pagination">
					{{ $temoignages->links() }}
				</div>
			@else
				<div class="testimonials-empty">
					<i class="fa fa-comments-o" aria-hidden="true"></i>
					<h2>Aucun témoignage pour le moment</h2>
					<p class="mb-0">Les témoignages seront publiés ici dès qu’ils seront disponibles.</p>
				</div>
			@endif
		</div>
	</section>
</div>
