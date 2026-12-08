<div class="site-footer">
    <style>
        .site-footer {
            --footer-ink: #173b46;
            --footer-teal: #087c78;
            --footer-gold: #d2a85a;
            --footer-text: rgba(255, 255, 255, .72);
        }

        .site-footer .footer-newsletter {
            position: relative;
            overflow: hidden;
            padding: 46px 0;
            background: radial-gradient(circle at 88% 20%, rgba(255, 255, 255, .17), transparent 25%), linear-gradient(120deg, #123b45 0%, #087c78 100%);
        }

        .site-footer .newsletter-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 30px;
        }

        .site-footer .newsletter-copy {
            display: flex;
            align-items: center;
            gap: 17px;
        }

        .site-footer .newsletter-icon {
            display: flex;
            width: 54px;
            height: 54px;
            flex: 0 0 54px;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(255, 255, 255, .25);
            border-radius: 16px;
            background: rgba(255, 255, 255, .12);
            color: #fff;
            font-size: 22px;
        }

        .site-footer .newsletter-copy h2 {
            margin: 0 0 6px;
            color: #fff;
            font-size: clamp(20px, 2.4vw, 26px);
            font-weight: 700;
        }

        .site-footer .newsletter-copy p {
            margin: 0;
            color: rgba(255, 255, 255, .82);
            font-size: 14px;
            line-height: 1.65;
        }

        .site-footer .newsletter-form {
            width: min(100%, 430px);
            flex: 0 0 430px;
        }

        .site-footer .newsletter-form .form-group {
            display: flex;
            gap: 8px;
            margin: 0;
        }

        .site-footer .newsletter-form input {
            min-width: 0;
            height: 48px;
            flex: 1;
            padding: 0 14px;
            border: 1px solid rgba(255, 255, 255, .35);
            border-radius: 7px;
            background: rgba(255, 255, 255, .98);
            color: var(--footer-ink);
            font-size: 13px;
            box-shadow: none;
        }

        .site-footer .newsletter-form input:focus {
            border-color: var(--footer-gold);
            outline: 3px solid rgba(210, 168, 90, .25);
        }

        .site-footer .newsletter-form .theme-btn {
            min-height: 48px;
            padding: 0 17px;
            border: 0;
            border-radius: 7px;
            background: var(--footer-gold);
            color: var(--footer-ink);
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
            transition: background .2s ease;
        }

        .site-footer .newsletter-form .theme-btn:hover {
            background: #e1bd78;
        }

        .site-footer .footer-main {
            position: relative;
            overflow: hidden;
            background: linear-gradient(115deg, rgba(13, 43, 52, .97), rgba(19, 57, 65, .95)), url('{{ asset('assets/img/footer-bg.jpg') }}') center / cover;
            color: var(--footer-text);
        }

        .site-footer .footer-main::before {
            position: absolute;
            top: -190px;
            right: -120px;
            width: 360px;
            height: 360px;
            border: 1px solid rgba(255, 255, 255, .07);
            border-radius: 50%;
            content: "";
            pointer-events: none;
        }

        .site-footer .footer-main > .container {
            position: relative;
            z-index: 1;
        }

        .site-footer .footer-main-inner {
            padding: 62px 0 48px;
        }

        .site-footer .footer-brand {
            margin-bottom: 24px;
        }

        .site-footer .footer-logos {
            display: flex;
            min-height: 52px;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .site-footer .footer-logo-link {
            display: inline-flex;
            max-width: 150px;
            align-items: center;
            justify-content: flex-start;
        }

        .site-footer .footer-logo-link img {
            display: block;
            max-width: 100%;
            max-height: 52px;
            object-fit: contain;
            object-position: left center;
        }

        .site-footer .footer-brand-name {
            margin: 0;
            color: #fff;
            font-size: 22px;
            font-weight: 700;
        }

        .site-footer .footer-description {
            max-width: 330px;
            margin: 0 0 20px;
            color: var(--footer-text);
            font-size: 13px;
            line-height: 1.8;
        }

        .site-footer .footer-support {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px;
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 9px;
            background: rgba(255, 255, 255, .05);
        }

        .site-footer .footer-support-icon {
            display: flex;
            width: 39px;
            height: 39px;
            flex: 0 0 39px;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: rgba(210, 168, 90, .16);
            color: var(--footer-gold);
            font-size: 16px;
        }

        .site-footer .footer-support p {
            margin: 0 0 3px;
            color: var(--footer-text);
            font-size: 11px;
        }

        .site-footer .footer-support a,
        .site-footer .footer-support span {
            color: #fff;
            font-size: 14px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .site-footer .footer-widget {
            margin-bottom: 24px;
        }

        .site-footer .footer-widget h2 {
            position: relative;
            margin: 0 0 22px;
            padding-bottom: 12px;
            color: #fff;
            font-size: 16px;
            font-weight: 700;
        }

        .site-footer .footer-widget h2::after {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 34px;
            height: 2px;
            background: var(--footer-gold);
            content: "";
        }

        .site-footer .footer-links,
        .site-footer .footer-contact-list,
        .site-footer .footer-social-list {
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .site-footer .footer-links li {
            margin-bottom: 12px;
        }

        .site-footer .footer-links a {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: var(--footer-text);
            font-size: 13px;
            transition: color .2s ease, transform .2s ease;
        }

        .site-footer .footer-links a i {
            color: var(--footer-gold);
            font-size: 11px;
        }

        .site-footer .footer-links a:hover {
            transform: translateX(3px);
            color: #fff;
            text-decoration: none;
        }

        .site-footer .footer-contact-list li {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            margin-bottom: 16px;
            color: var(--footer-text);
            font-size: 13px;
            line-height: 1.65;
            overflow-wrap: anywhere;
        }

        .site-footer .footer-contact-list li i {
            width: 15px;
            padding-top: 3px;
            color: var(--footer-gold);
            text-align: center;
        }

        .site-footer .footer-contact-list a {
            color: var(--footer-text);
        }

        .site-footer .footer-contact-list a:hover {
            color: #fff;
            text-decoration: none;
        }

        .site-footer .footer-social-list {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
            margin-top: 22px;
        }

        .site-footer .footer-social-list a {
            display: flex;
            width: 38px;
            height: 38px;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(255, 255, 255, .18);
            border-radius: 50%;
            color: #fff;
            font-size: 14px;
            transition: border-color .2s ease, background .2s ease, transform .2s ease;
        }

        .site-footer .footer-social-list a:hover {
            transform: translateY(-2px);
            border-color: var(--footer-gold);
            background: var(--footer-gold);
            color: var(--footer-ink);
        }

        .site-footer .footer-contact-empty {
            color: var(--footer-text);
            font-size: 13px;
            line-height: 1.7;
        }

        .site-footer .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, .12);
            background: rgba(7, 28, 35, .45);
        }

        .site-footer .footer-bottom-inner {
            display: flex;
            min-height: 66px;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding-top: 12px;
            padding-bottom: 12px;
        }

        .site-footer .footer-copyright {
            margin: 0;
            color: rgba(255, 255, 255, .65);
            font-size: 12px;
        }

        .site-footer .footer-copyright a {
            color: #fff;
            font-weight: 700;
        }

        .site-footer .footer-legal {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .site-footer .footer-legal a {
            color: rgba(255, 255, 255, .65);
            font-size: 12px;
        }

        .site-footer .footer-legal a:hover {
            color: #fff;
            text-decoration: none;
        }

        @media (max-width: 767px) {
            .site-footer .footer-newsletter {
                padding: 36px 0;
            }

            .site-footer .newsletter-inner {
                align-items: stretch;
                flex-direction: column;
                gap: 20px;
            }

            .site-footer .newsletter-form {
                width: 100%;
                flex: 1 1 auto;
            }

            .site-footer .footer-main-inner {
                padding: 46px 0 30px;
            }

            .site-footer .footer-bottom-inner {
                align-items: flex-start;
                flex-direction: column;
                gap: 10px;
            }
        }

        @media (max-width: 420px) {
            .site-footer .newsletter-copy {
                align-items: flex-start;
                gap: 12px;
            }

            .site-footer .newsletter-icon {
                width: 44px;
                height: 44px;
                flex-basis: 44px;
                border-radius: 12px;
                font-size: 18px;
            }

            .site-footer .newsletter-form .form-group {
                align-items: stretch;
                flex-direction: column;
            }
        }
    </style>

    <section class="footer-newsletter" aria-labelledby="footer-newsletter-title">
        <div class="container">
            <div class="newsletter-inner">
                <div class="newsletter-copy">
                    <span class="newsletter-icon"><i class="fa fa-envelope-o" aria-hidden="true"></i></span>
                    <div class="subscribe-content">
                        <h2 id="footer-newsletter-title">Abonnez-vous et restez informé</h2>
                        <p>Recevez nos dernières actualités et mises à jour par e-mail.</p>
                    </div>
                </div>
                <form class="newsletter-form">
                    <div class="form-group">
                        <input type="email" name="Email" aria-label="Votre adresse e-mail" placeholder="Votre adresse e-mail" required>
                        <button type="submit" class="theme-btn">S’abonner</button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <footer class="footer-main">
        <div class="container">
            <div class="row footer-main-inner">
                <div class="col-lg-4 col-md-6 col-12">
                    <section class="footer-widget footer-brand">
                        <div class="footer-logos">
                            @if ($enterprise && $enterprise->logo)
                                <a class="footer-logo-link" href="{{ route('home') }}" aria-label="{{ $enterprise->name ?? 'Accueil Top Santé Fukang' }}">
                                    <img src="{{ asset('storage/' . $enterprise->logo) }}" alt="{{ $enterprise->name ?? 'Top Santé Fukang' }}">
                                </a>
                            @elseif ($enterprise && $enterprise->name)
                                <p class="footer-brand-name">{{ $enterprise->name }}</p>
                            @else
                                <p class="footer-brand-name">Top Santé Fukang</p>
                            @endif
                            @if ($enterprise && $enterprise->logo2)
                                <a class="footer-logo-link" href="{{ route('home') }}" aria-label="Accueil">
                                    <img src="{{ asset('storage/' . $enterprise->logo2) }}" alt="">
                                </a>
                            @endif
                        </div>
                        @if ($enterprise && $enterprise->about)
                            <p class="footer-description">{{ \Illuminate\Support\Str::limit(strip_tags($enterprise->about), 180) }}</p>
                        @endif
                        @if ($contactInfo && $contactInfo->phone)
                            <div class="footer-support">
                                <span class="footer-support-icon"><i class="fa fa-headphones" aria-hidden="true"></i></span>
                                <div>
                                    <p>Parlez à notre support</p>
                                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $contactInfo->phone) }}">{{ $contactInfo->phone }}</a>
                                </div>
                            </div>
                        @endif
                    </section>
                </div>

                <div class="col-lg-3 col-md-6 col-12">
                    <nav class="footer-widget" aria-label="Liens rapides">
                        <h2>Liens rapides</h2>
                        <ul class="footer-links">
                            <li><a href="{{ route('home') }}"><i class="fa fa-angle-right" aria-hidden="true"></i>Accueil</a></li>
                            <li><a href="{{ route('about') }}"><i class="fa fa-angle-right" aria-hidden="true"></i>À propos</a></li>
                            <li><a href="{{ route('produits') }}"><i class="fa fa-angle-right" aria-hidden="true"></i>Nos produits</a></li>
                            <li><a href="{{ route('contact') }}"><i class="fa fa-angle-right" aria-hidden="true"></i>Contact</a></li>
                        </ul>
                    </nav>
                </div>

                <div class="col-lg-5 col-md-12 col-12">
                    <section class="footer-widget">
                        <h2>Contact</h2>
                        @if ($contactInfo)
                            <ul class="footer-contact-list">
                                @if ($contactInfo->address)
                                    <li><i class="fa fa-map-marker" aria-hidden="true"></i><span>{{ $contactInfo->address }}</span></li>
                                @endif
                                @if ($contactInfo->phone)
                                    <li><i class="fa fa-phone" aria-hidden="true"></i><a href="tel:{{ preg_replace('/[^0-9+]/', '', $contactInfo->phone) }}">{{ $contactInfo->phone }}</a></li>
                                @endif
                                @if ($contactInfo->email)
                                    <li><i class="fa fa-envelope" aria-hidden="true"></i><a href="mailto:{{ $contactInfo->email }}">{{ $contactInfo->email }}</a></li>
                                @endif
                            </ul>
                        @else
                            <p class="footer-contact-empty">Les coordonnées seront bientôt disponibles.</p>
                        @endif

                        @if ($socials->isNotEmpty())
                            <ul class="footer-social-list" aria-label="Réseaux sociaux">
                                @foreach ($socials as $social)
                                    <li>
                                        <a href="{{ $social->url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $social->name ?? 'Réseau social' }}">
                                            <i class="{{ $social->icon }}" aria-hidden="true"></i>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </section>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="container">
                <div class="footer-bottom-inner">
                    <p class="footer-copyright">Copyright © {{ date('Y') }} TOPSAF. Développé par <a href="https://christianbetoko.dev" target="_blank" rel="noopener noreferrer">CB</a></p>
                    <ul class="footer-legal">
                        <li><a href="#">Politique de confidentialité</a></li>
                        <li><a href="#">Conditions d’utilisation</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>
</div>
