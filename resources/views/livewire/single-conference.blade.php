@php
    $descriptionText = trim(preg_replace('/\s+/', ' ', strip_tags($conference->description ?? '')));
    $videoUrl = $conference->video_url;
    $videoEmbedUrl = null;
    $safeVideoUrl = null;

    if ($videoUrl && filter_var($videoUrl, FILTER_VALIDATE_URL)) {
        $videoParts = parse_url($videoUrl);

        if (is_array($videoParts) && in_array($videoParts['scheme'] ?? '', ['http', 'https'], true)) {
            $videoHost = strtolower($videoParts['host'] ?? '');
            $videoPath = trim($videoParts['path'] ?? '', '/');
            $videoSegments = $videoPath === '' ? [] : explode('/', $videoPath);
            $videoQuery = [];
            parse_str($videoParts['query'] ?? '', $videoQuery);
            $safeVideoUrl = $videoUrl;

            if (in_array($videoHost, ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtu.be', 'www.youtu.be'], true)) {
                $videoId = $videoHost === 'youtu.be' || $videoHost === 'www.youtu.be'
                    ? ($videoSegments[0] ?? '')
                    : ($videoQuery['v'] ?? '');

                if ($videoId === '' && in_array($videoSegments[0] ?? '', ['embed', 'shorts', 'live'], true)) {
                    $videoId = $videoSegments[1] ?? '';
                }

                if (preg_match('/^[A-Za-z0-9_-]{11}$/', $videoId)) {
                    $videoEmbedUrl = 'https://www.youtube-nocookie.com/embed/' . $videoId;
                }
            } elseif (in_array($videoHost, ['vimeo.com', 'www.vimeo.com', 'player.vimeo.com'], true)) {
                $videoId = end($videoSegments);

                if (is_string($videoId) && preg_match('/^\d+$/', $videoId)) {
                    $videoEmbedUrl = 'https://player.vimeo.com/video/' . $videoId;
                }
            }
        }
    }
@endphp

@section('title', $conference->title . ' | TOP SANTÉ FUKANG')

@section('meta_tags')
    <meta property="og:title" content="{{ $conference->title }}">
    <meta property="og:description" content="{{ \Illuminate\Support\Str::limit($descriptionText, 160) }}">
    @if ($conference->image)
        <meta property="og:image" content="{{ asset('storage/' . $conference->image) }}">
        <meta name="twitter:image" content="{{ asset('storage/' . $conference->image) }}">
    @endif
    <meta property="og:type" content="article">
    <meta name="twitter:title" content="{{ $conference->title }}">
    <meta name="twitter:description" content="{{ \Illuminate\Support\Str::limit($descriptionText, 160) }}">
    <meta name="twitter:card" content="summary_large_image">
@endsection

<div class="single-conference-page">
    <style>
        .single-conference-page {
            --sc-ink: #173b46;
            --sc-teal: #087c78;
            --sc-mint: #eaf6f3;
            --sc-muted: #63777c;
        }

        .single-conference-page .breadcrumbs {
            position: relative;
            overflow: hidden;
            padding: 66px 0;
            background-image: linear-gradient(110deg, rgba(18, 59, 69, .97), rgba(8, 124, 120, .84)), url('{{ asset('assets/img/footer-bg.jpg') }}') !important;
            background-position: center;
            background-size: cover;
        }

        .single-conference-page .breadcrumbs-content h2 {
            max-width: 800px;
            margin: 0 0 12px;
            color: #fff;
            font-size: clamp(32px, 4vw, 48px);
            line-height: 1.15;
            overflow-wrap: anywhere;
        }

        .single-conference-page .breadcrumbs-content h2::before {
            background: #d2a85a;
        }

        .single-conference-page .conference-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 14px;
            color: #cfe9df;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .single-conference-page .breadcrumbs-menu {
            padding-top: 40px;
        }

        .single-conference-page .breadcrumbs-menu li.active a {
            overflow-wrap: anywhere;
        }

        .single-conference-page .conference-detail-section {
            position: relative;
            overflow: hidden;
            padding: 64px 0 84px;
            background: #f5f9f8;
        }

        .single-conference-page .conference-detail-section::before {
            position: absolute;
            top: -225px;
            right: -155px;
            width: 460px;
            height: 460px;
            border: 1px solid rgba(8, 124, 120, .1);
            border-radius: 50%;
            content: "";
            pointer-events: none;
        }

        .single-conference-page .conference-main,
        .single-conference-page .conference-sidebar {
            position: relative;
            z-index: 1;
        }

        .single-conference-page .conference-card,
        .single-conference-page .conference-registration-card,
        .single-conference-page .conference-video-card {
            overflow: hidden;
            border: 1px solid #e5eeeb;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 14px 36px rgba(23, 59, 70, .07);
        }

        .single-conference-page .conference-cover {
            position: relative;
            overflow: hidden;
            aspect-ratio: 16 / 9;
            background: linear-gradient(145deg, #dcece7, #b9d8ce);
        }

        .single-conference-page .conference-cover img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }

        .single-conference-page .conference-cover-placeholder {
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--sc-teal);
        }

        .single-conference-page .conference-cover-placeholder i {
            font-size: clamp(54px, 8vw, 88px);
        }

        .single-conference-page .conference-card-content {
            padding: clamp(24px, 4vw, 42px);
        }

        .single-conference-page .conference-kicker {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 14px;
            padding: 8px 13px;
            border: 1px solid rgba(8, 124, 120, .16);
            border-radius: 30px;
            background: var(--sc-mint);
            color: var(--sc-teal);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        .single-conference-page .conference-card-content h1 {
            margin: 0 0 22px;
            color: var(--sc-ink);
            font-size: clamp(27px, 3.4vw, 38px);
            font-weight: 700;
            line-height: 1.25;
            overflow-wrap: anywhere;
        }

        .single-conference-page .conference-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 26px;
        }

        .single-conference-page .conference-meta-item {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 13px;
            border: 1px solid #e5eeeb;
            border-radius: 7px;
            background: #fbfdfc;
            color: var(--sc-muted);
            font-size: 13px;
            line-height: 1.4;
        }

        .single-conference-page .conference-meta-item i {
            color: var(--sc-teal);
        }

        .single-conference-page .conference-description {
            color: #4e6267;
            font-size: 16px;
            line-height: 1.9;
            overflow-wrap: anywhere;
        }

        .single-conference-page .conference-description p:last-child {
            margin-bottom: 0;
        }

        .single-conference-page .conference-registration-card {
            position: sticky;
            top: 24px;
            padding: 26px;
        }

        .single-conference-page .registration-icon {
            display: flex;
            width: 52px;
            height: 52px;
            align-items: center;
            justify-content: center;
            margin-bottom: 18px;
            border-radius: 13px;
            background: var(--sc-mint);
            color: var(--sc-teal);
            font-size: 22px;
        }

        .single-conference-page .conference-registration-card h2 {
            margin: 0 0 10px;
            color: var(--sc-ink);
            font-size: 22px;
            font-weight: 700;
        }

        .single-conference-page .registration-intro {
            margin: 0 0 22px;
            color: var(--sc-muted);
            font-size: 14px;
            line-height: 1.7;
        }

        .single-conference-page .conference-facts {
            margin: 0 0 22px;
            padding: 0;
            list-style: none;
        }

        .single-conference-page .conference-facts li {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 14px 0;
            border-top: 1px solid #edf2f0;
            color: #40575d;
            font-size: 14px;
            line-height: 1.55;
            overflow-wrap: anywhere;
        }

        .single-conference-page .conference-facts li i {
            width: 17px;
            padding-top: 2px;
            color: var(--sc-teal);
            text-align: center;
        }

        .single-conference-page .conference-actions {
            display: grid;
            gap: 10px;
        }

        .single-conference-page .conference-action {
            display: inline-flex;
            min-height: 46px;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 11px 16px;
            border: 1px solid var(--sc-teal);
            border-radius: 7px;
            background: #fff;
            color: var(--sc-teal);
            cursor: pointer;
            font: inherit;
            font-size: 13px;
            font-weight: 700;
            text-align: center;
            text-decoration: none;
            transition: color .2s ease, background .2s ease, border-color .2s ease;
        }

        .single-conference-page .conference-action:hover,
        .single-conference-page .conference-action:focus-visible {
            background: var(--sc-mint);
            color: var(--sc-ink);
            text-decoration: none;
        }

        .single-conference-page .conference-action-primary {
            border-color: var(--sc-teal);
            background: var(--sc-teal);
            color: #fff;
        }

        .single-conference-page .conference-action-primary:hover,
        .single-conference-page .conference-action-primary:focus-visible {
            border-color: var(--sc-ink);
            background: var(--sc-ink);
            color: #fff;
        }

        .single-conference-page .conference-video-card {
            margin-top: 24px;
            padding: 24px;
        }

        .single-conference-page .conference-video-card h2 {
            margin: 0 0 16px;
            color: var(--sc-ink);
            font-size: 20px;
            font-weight: 700;
        }

        .single-conference-page .conference-video-frame {
            position: relative;
            overflow: hidden;
            aspect-ratio: 16 / 9;
            border-radius: 10px;
            background: #102c32;
        }

        .single-conference-page .conference-video-frame iframe {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }

        .single-conference-page .conference-video-unavailable {
            margin: 0;
            color: var(--sc-muted);
            font-size: 14px;
            line-height: 1.7;
        }

        .single-conference-page .conference-video-unavailable a {
            color: var(--sc-teal);
            font-weight: 700;
        }

        @media (max-width: 767px) {
            .single-conference-page .breadcrumbs {
                padding: 50px 0;
            }

            .single-conference-page .breadcrumbs-menu {
                float: none;
                padding-top: 22px;
                text-align: left;
            }

            .single-conference-page .conference-detail-section {
                padding: 42px 0 58px;
            }

            .single-conference-page .conference-sidebar {
                margin-top: 22px;
            }

            .single-conference-page .conference-registration-card {
                position: static;
            }

            .single-conference-page .conference-video-card {
                padding: 18px;
            }
        }
    </style>

    <div class="breadcrumbs site-breadcrumbs">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 col-md-7 col-12">
                    <div class="breadcrumbs-content">
                        <span class="conference-eyebrow"><i class="fa fa-microphone" aria-hidden="true"></i> Conférence &amp; BBS</span>
                        <h2>{{ $conference->title }}</h2>
                    </div>
                </div>
                <div class="col-lg-4 col-md-5 col-12">
                    <div class="breadcrumbs-menu">
                        <ul>
                            <li><a href="{{ route('home') }}">Accueil</a><i class="fa fa-angle-double-right" aria-hidden="true"></i></li>
                            <li><a href="{{ route('conferences') }}">Conférences</a><i class="fa fa-angle-double-right" aria-hidden="true"></i></li>
                            <li class="active"><a href="{{ route('conference', $conference->slug) }}">{{ $conference->title }}</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="conference-detail-section">
        <div class="container">
            <div class="row">
                <main class="col-lg-8 col-12 conference-main">
                    <article class="conference-card">
                        <div class="conference-cover {{ $conference->image ? '' : 'conference-cover-placeholder' }}">
                            @if ($conference->image)
                                <img src="{{ asset('storage/' . $conference->image) }}" alt="{{ $conference->title }}" fetchpriority="high">
                            @else
                                <i class="fa fa-microphone" aria-hidden="true"></i>
                            @endif
                        </div>

                        <div class="conference-card-content">
                            <span class="conference-kicker"><i class="fa fa-heartbeat" aria-hidden="true"></i> Top Santé Fukang</span>
                            <h1>{{ $conference->title }}</h1>

                            <div class="conference-meta">
                                @if ($conference->_date)
                                    <span class="conference-meta-item">
                                        <i class="fa fa-calendar" aria-hidden="true"></i>
                                        {{ \Carbon\Carbon::parse($conference->_date)->translatedFormat('d F Y') }}
                                    </span>
                                @endif
                                @if ($conference->location)
                                    <span class="conference-meta-item">
                                        <i class="fa fa-map-marker" aria-hidden="true"></i>
                                        {{ $conference->location }}
                                    </span>
                                @endif
                                @if ($conference->price !== null && $conference->price !== '')
                                    <span class="conference-meta-item">
                                        <i class="fa fa-tag" aria-hidden="true"></i>
                                        {{ $conference->price }}
                                    </span>
                                @endif
                            </div>

                            @if ($conference->description)
                                <div class="conference-description">
                                    {!! nl2br(e($conference->description)) !!}
                                </div>
                            @endif
                        </div>
                    </article>

                    @if ($videoUrl)
                        <section class="conference-video-card" aria-labelledby="conference-video-title">
                            <h2 id="conference-video-title"><i class="fa fa-play-circle" aria-hidden="true"></i> Vidéo de la conférence</h2>
                            @if ($videoEmbedUrl)
                                <div class="conference-video-frame">
                                    <iframe
                                        src="{{ $videoEmbedUrl }}"
                                        title="Vidéo : {{ $conference->title }}"
                                        loading="lazy"
                                        referrerpolicy="strict-origin-when-cross-origin"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                        allowfullscreen>
                                    </iframe>
                                </div>
                            @else
                                <p class="conference-video-unavailable">
                                    Cette vidéo ne peut pas être intégrée ici.
                                    @if ($safeVideoUrl)
                                        <a href="{{ $safeVideoUrl }}" target="_blank" rel="noopener noreferrer">Ouvrir la vidéo dans un nouvel onglet</a>
                                    @endif
                                </p>
                            @endif
                        </section>
                    @endif
                </main>

                <aside class="col-lg-4 col-12 conference-sidebar">
                    <div class="conference-registration-card">
                        <div class="registration-icon"><i class="fa fa-calendar-check-o" aria-hidden="true"></i></div>
                        <h2>Participer à cette conférence</h2>
                        <p class="registration-intro">Retrouvez les informations pratiques et réservez votre place.</p>

                        <ul class="conference-facts">
                            @if ($conference->_date)
                                <li><i class="fa fa-calendar" aria-hidden="true"></i><span><strong>Date</strong><br>{{ \Carbon\Carbon::parse($conference->_date)->translatedFormat('d F Y') }}</span></li>
                            @endif
                            @if ($conference->location)
                                <li><i class="fa fa-map-marker" aria-hidden="true"></i><span><strong>Lieu</strong><br>{{ $conference->location }}</span></li>
                            @endif
                            @if ($conference->price !== null && $conference->price !== '')
                                <li><i class="fa fa-tag" aria-hidden="true"></i><span><strong>Tarif</strong><br>{{ $conference->price }}</span></li>
                            @endif
                        </ul>

                        <div class="conference-actions">
                            <a class="conference-action conference-action-primary" href="{{ route('inscription-conference', $conference->slug) }}">
                                <i class="fa fa-edit" aria-hidden="true"></i> S’inscrire
                            </a>
                            <button
                                type="button"
                                class="conference-action js-conference-share"
                                data-title="{{ $conference->title }}"
                                data-url="{{ url()->current() }}">
                                <i class="fa fa-share-alt" aria-hidden="true"></i> Partager
                            </button>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</div>

<script>
    document.querySelectorAll('.js-conference-share').forEach((button) => {
        button.addEventListener('click', async () => {
            const title = button.dataset.title;
            const url = button.dataset.url;

            if (navigator.share) {
                try {
                    await navigator.share({ title, url });
                } catch (error) {
                    if (error.name !== 'AbortError') {
                        console.error('Le partage a échoué.', error);
                    }
                }
                return;
            }

            try {
                await navigator.clipboard.writeText(url);
                button.innerHTML = '<i class="fa fa-check" aria-hidden="true"></i> Lien copié';
            } catch (error) {
                window.prompt('Copiez le lien de la conférence :', url);
            }
        });
    });
</script>
