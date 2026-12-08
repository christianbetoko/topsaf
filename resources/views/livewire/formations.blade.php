<div class="formations-page">
	<style>
		.formations-page {
			--formation-ink: #173b46;
			--formation-teal: #087c78;
			--formation-mint: #eaf6f3;
			--formation-muted: #63777c;
		}

		.formations-page .breadcrumbs {
			position: relative;
			overflow: hidden;
			padding: 72px 0;
			background-image: linear-gradient(110deg, rgba(18, 59, 69, .96), rgba(8, 124, 120, .82)), url('{{ asset('assets/img/footer-bg.jpg') }}') !important;
			background-position: center;
			background-size: cover;
		}

		.formations-page .breadcrumbs-content {
			padding-right: 20px;
		}

		.formations-page .breadcrumbs-content h2 {
			margin-bottom: 12px;
			font-size: clamp(32px, 4vw, 46px);
		}

		.formations-page .breadcrumbs-content h2::before {
			background: #d2a85a;
		}

		.formations-page .breadcrumbs-menu {
			padding-top: 40px;
		}

		.formations-page .formations-section {
			position: relative;
			overflow: hidden;
			padding: 78px 0 90px;
			background: #f5f9f8;
		}

		.formations-page .formations-section::before {
			position: absolute;
			top: -210px;
			right: -150px;
			width: 460px;
			height: 460px;
			border: 1px solid rgba(8, 124, 120, .1);
			border-radius: 50%;
			content: "";
		}

		.formations-page .formations-heading {
			margin-bottom: 38px;
		}

		.formations-page .formations-kicker {
			display: inline-flex;
			align-items: center;
			gap: 8px;
			margin-bottom: 14px;
			padding: 8px 13px;
			border: 1px solid rgba(8, 124, 120, .16);
			border-radius: 30px;
			background: var(--formation-mint);
			color: var(--formation-teal);
			font-size: 11px;
			font-weight: 700;
			letter-spacing: 1.4px;
			text-transform: uppercase;
		}

		.formations-page .formations-heading h1 {
			margin: 0 0 12px;
			color: var(--formation-ink);
			font-size: clamp(30px, 3.8vw, 42px);
			font-weight: 700;
		}

		.formations-page .formations-heading p {
			max-width: 650px;
			margin: 0 auto;
			color: var(--formation-muted);
			font-size: 16px;
			line-height: 1.8;
		}

		.formations-page .formation-card {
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

		.formations-page .formation-card:hover {
			transform: translateY(-5px);
			box-shadow: 0 20px 42px rgba(23, 59, 70, .13);
		}

		.formations-page .formation-visual {
			position: relative;
			overflow: hidden;
			aspect-ratio: 16 / 10;
			background: #dcece7;
		}

		.formations-page .formation-visual img {
			display: block;
			width: 100%;
			height: 100%;
			object-fit: cover;
			object-position: center;
			transition: transform .35s ease;
		}

		.formations-page .formation-card:hover .formation-visual img {
			transform: scale(1.035);
		}

		.formations-page .formation-visual-placeholder {
			display: flex;
			align-items: center;
			justify-content: center;
			background: radial-gradient(circle at 75% 25%, rgba(255, 255, 255, .36), transparent 28%), linear-gradient(145deg, #dcece7, #b9d8ce);
			color: var(--formation-teal);
		}

		.formations-page .formation-visual-placeholder i {
			font-size: 48px;
		}

		.formations-page .formation-date,
		.formations-page .formation-price {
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

		.formations-page .formation-date {
			bottom: 14px;
			left: 14px;
			background: rgba(18, 59, 69, .88);
			color: #fff;
		}

		.formations-page .formation-price {
			top: 14px;
			right: 14px;
			background: #fff;
			color: var(--formation-teal);
			box-shadow: 0 4px 12px rgba(0, 0, 0, .1);
		}

		.formations-page .formation-content {
			display: flex;
			flex: 1;
			flex-direction: column;
			padding: 24px;
		}

		.formations-page .formation-code {
			margin-bottom: 9px;
			color: var(--formation-teal);
			font-size: 11px;
			font-weight: 700;
			letter-spacing: 1px;
			text-transform: uppercase;
		}

		.formations-page .formation-content h2 {
			margin: 0 0 8px;
			font-size: 21px;
			font-weight: 700;
			line-height: 1.35;
		}

		.formations-page .formation-content h2 a {
			color: var(--formation-ink);
			transition: color .2s ease;
		}

		.formations-page .formation-content h2 a:hover {
			color: var(--formation-teal);
		}

		.formations-page .formation-subtitle {
			margin: 0 0 10px;
			color: var(--formation-teal);
			font-size: 14px;
			font-weight: 600;
		}

		.formations-page .formation-description {
			display: -webkit-box;
			overflow: hidden;
			margin: 0 0 18px;
			color: var(--formation-muted);
			font-size: 14px;
			line-height: 1.7;
			-webkit-box-orient: vertical;
			-webkit-line-clamp: 3;
		}

		.formations-page .formation-meta {
			display: grid;
			gap: 9px;
			margin: auto 0 20px;
			padding: 15px 0;
			border-top: 1px solid #edf2f0;
			border-bottom: 1px solid #edf2f0;
		}

		.formations-page .formation-meta span {
			display: flex;
			align-items: flex-start;
			gap: 9px;
			color: var(--formation-muted);
			font-size: 13px;
			line-height: 1.5;
		}

		.formations-page .formation-meta i {
			width: 15px;
			padding-top: 2px;
			color: var(--formation-teal);
			text-align: center;
		}

		.formations-page .formation-actions {
			display: flex;
			flex-wrap: wrap;
			gap: 9px;
		}

		.formations-page .formation-action {
			display: inline-flex;
			flex: 1 1 auto;
			align-items: center;
			justify-content: center;
			gap: 8px;
			min-height: 42px;
			padding: 10px 12px;
			border: 1px solid var(--formation-teal);
			border-radius: 6px;
			color: var(--formation-teal);
			font-size: 12px;
			font-weight: 700;
			text-align: center;
			transition: color .2s ease, background .2s ease;
		}

		.formations-page .formation-action:hover {
			background: var(--formation-mint);
			color: var(--formation-ink);
		}

		.formations-page .formation-action-primary {
			background: var(--formation-teal);
			color: #fff;
		}

		.formations-page .formation-action-primary:hover {
			background: var(--formation-ink);
			color: #fff;
		}

		.formations-page .formations-pagination {
			margin-top: 28px;
		}

		.formations-page .formations-empty {
			padding: 48px 24px;
			border: 1px dashed #cbded8;
			border-radius: 15px;
			background: rgba(255, 255, 255, .75);
			color: var(--formation-muted);
			text-align: center;
		}

		.formations-page .formations-empty i {
			display: block;
			margin-bottom: 12px;
			color: var(--formation-teal);
			font-size: 34px;
		}

		.formations-page .formations-empty h2 {
			margin: 0 0 8px;
			color: var(--formation-ink);
			font-size: 22px;
		}

		@media (max-width: 767px) {
			.formations-page .breadcrumbs {
				padding: 52px 0;
			}

			.formations-page .breadcrumbs-menu {
				float: none;
				padding-top: 22px;
				text-align: left;
			}

			.formations-page .formations-section {
				padding: 58px 0 68px;
			}

			.formations-page .formations-heading {
				margin-bottom: 26px;
			}

			.formations-page .formation-content {
				padding: 21px;
			}
		}
	</style>

	<div class="breadcrumbs site-breadcrumbs">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-7 col-md-7 col-12">
					<div class="breadcrumbs-content">
						<h2>Programmes de formation</h2>
						<p>Développez vos compétences avec Top Santé Fukang.</p>
					</div>
				</div>
				<div class="col-lg-5 col-md-5 col-12">
					<div class="breadcrumbs-menu">
						<ul>
							<li><a href="{{ route('home') }}">Accueil</a><i class="fa fa-angle-double-right"></i></li>
							<li class="active"><a href="{{ route('formations') }}">Formations</a></li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>

	<section class="formations-section">
		<div class="container">
			<div class="formations-heading text-center">
				<span class="formations-kicker"><i class="fa fa-graduation-cap" aria-hidden="true"></i> Se former</span>
				<h1>Nos programmes</h1>
				<p>Parcourez les formations disponibles et consultez les détails pour choisir celle qui vous correspond.</p>
			</div>

			@if ($formations->count())
				<div class="row">
					@foreach ($formations as $formation)
						<div class="col-lg-4 col-md-6 col-12 mb-4">
							<article class="formation-card">
								<div class="formation-visual {{ $formation->image ? '' : 'formation-visual-placeholder' }}">
									@if ($formation->image)
										<img src="{{ asset('storage/' . $formation->image) }}" alt="{{ $formation->title }}" loading="lazy">
									@else
										<i class="fa fa-graduation-cap" aria-hidden="true"></i>
									@endif
									@if ($formation->start_date)
										<span class="formation-date">
											<i class="fa fa-calendar" aria-hidden="true"></i>
											{{ \Carbon\Carbon::parse($formation->start_date)->format('d/m/Y') }}
											@if ($formation->end_date)
												– {{ \Carbon\Carbon::parse($formation->end_date)->format('d/m/Y') }}
											@endif
										</span>
									@endif
									@if ($formation->price !== null && $formation->price !== '')
										<span class="formation-price">{{ $formation->price }}</span>
									@endif
								</div>

								<div class="formation-content">
									@if ($formation->code)
										<span class="formation-code">{{ $formation->code }}</span>
									@endif
									<h2><a href="{{ route('formation', $formation->slug) }}">{{ $formation->title }}</a></h2>
									@if ($formation->subtitle)
										<p class="formation-subtitle">{{ $formation->subtitle }}</p>
									@endif
									@if ($formation->description)
										<p class="formation-description">{{ $formation->description }}</p>
									@endif

									@if ($formation->instructor || $formation->duration || $formation->location)
										<div class="formation-meta">
											@if ($formation->instructor)
												<span><i class="fa fa-user" aria-hidden="true"></i>{{ $formation->instructor }}</span>
											@endif
											@if ($formation->duration)
												<span><i class="fa fa-clock-o" aria-hidden="true"></i>{{ $formation->duration }}</span>
											@endif
											@if ($formation->location)
												<span><i class="fa fa-map-marker" aria-hidden="true"></i>{{ $formation->location }}</span>
											@endif
										</div>
									@endif

									<div class="formation-actions">
										<a href="{{ route('formation', $formation->slug) }}" class="formation-action">
											<i class="fa fa-arrow-right" aria-hidden="true"></i> Détails
										</a>
										<a href="{{ route('inscription-formation', $formation->slug) }}" class="formation-action formation-action-primary">
											<i class="fa fa-edit" aria-hidden="true"></i> S’inscrire
										</a>
									</div>
								</div>
							</article>
						</div>
					@endforeach
				</div>

				@if ($formations->hasPages())
					<div class="d-flex justify-content-center formations-pagination">
						{{ $formations->links() }}
					</div>
				@endif
			@else
				<div class="formations-empty">
					<i class="fa fa-graduation-cap" aria-hidden="true"></i>
					<h2>Aucune formation disponible pour le moment</h2>
					<p class="mb-0">Les prochains programmes seront publiés ici.</p>
				</div>
			@endif
		</div>
	</section>
</div>
