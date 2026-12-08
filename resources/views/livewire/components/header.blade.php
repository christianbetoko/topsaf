@php
    $enterpriseName = $enterprise->name ?? 'Top Santé Fukang';
    $fallbackLogo = asset('assets/img/logo.png');
    $leftLogo = $enterprise && $enterprise->logo ? asset('storage/' . $enterprise->logo) : $fallbackLogo;
    $rightLogo = $enterprise && $enterprise->logo2 ? asset('storage/' . $enterprise->logo2) : $leftLogo;
    $aboutIsActive = request()->routeIs('about', 'history', 'nos-adresses', 'testimolnials');
    $activitiesAreActive = request()->routeIs('formations', 'conferences', 'evenements');
@endphp

<div class="site-header">
    <header class="header">
        <div class="container">
            <div class="header-inner site-header-inner">
                <a class="header-brand header-brand-left" href="{{ route('home') }}" aria-label="{{ $enterpriseName }} - accueil">
                    <img src="{{ $leftLogo }}" alt="{{ $enterpriseName }}" width="150" height="62">
                </a>

                <nav class="main-menu-top" aria-label="Navigation principale">
                    <div class="main-menu">
                        <div class="navbar">
                            <div class="nav-item">
                                <ul class="nav-menu mobile-menu navigation">
                                    <li class="{{ request()->routeIs('home') ? 'active' : '' }}">
                                        <a href="{{ route('home') }}">Accueil</a>
                                    </li>
                                    <li class="{{ $aboutIsActive ? 'active' : '' }}">
                                        <a href="{{ route('about') }}" aria-haspopup="true">À propos <i class="fa fa-angle-down" aria-hidden="true"></i></a>
                                        <ul class="sub-menu">
                                            <li class="{{ request()->routeIs('about') ? 'active' : '' }}"><a href="{{ route('about') }}">À propos</a></li>
                                            <li class="{{ request()->routeIs('history') ? 'active' : '' }}"><a href="{{ route('history') }}">Historique</a></li>
                                            <li class="{{ request()->routeIs('nos-adresses') ? 'active' : '' }}"><a href="{{ route('nos-adresses') }}">Nos adresses</a></li>
                                            <li class="{{ request()->routeIs('testimolnials') ? 'active' : '' }}"><a href="{{ route('testimolnials') }}">Témoignages</a></li>
                                        </ul>
                                    </li>
                                    <li class="{{ $activitiesAreActive ? 'active' : '' }}">
                                        <a href="{{ route('formations') }}" aria-haspopup="true">Activités <i class="fa fa-angle-down" aria-hidden="true"></i></a>
                                        <ul class="sub-menu">
                                            <li class="{{ request()->routeIs('formations') ? 'active' : '' }}"><a href="{{ route('formations') }}">Nos programmes</a></li>
                                            <li class="{{ request()->routeIs('conferences') ? 'active' : '' }}"><a href="{{ route('conferences') }}">Nos conférences</a></li>
                                            <li class="{{ request()->routeIs('evenements') ? 'active' : '' }}"><a href="{{ route('evenements') }}">Événements</a></li>
                                        </ul>
                                    </li>
                                    <li class="{{ request()->routeIs('produits', 'produit') ? 'active' : '' }}">
                                        <a href="{{ route('produits') }}">Nos produits</a>
                                    </li>
                                    <li class="{{ request()->routeIs('contact') ? 'active' : '' }}">
                                        <a href="{{ route('contact') }}">Contact</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </nav>

                <div class="mobile-nav-center">
                    <div class="mobile-nav"></div>
                </div>

                <a class="header-brand header-brand-right" href="{{ route('home') }}" aria-label="{{ $enterpriseName }} - accueil">
                    <img src="{{ $rightLogo }}" alt="{{ $enterpriseName }}" width="150" height="62">
                </a>
            </div>
        </div>
    </header>

    <style>
        .site-header {
            position: relative;
            z-index: 2000;
        }

        .site-header .header {
            z-index: 2000;
            background: rgba(255, 255, 255, .98);
            box-shadow: 0 8px 28px rgba(23, 59, 70, .09);
        }

        .site-header .header.sticky {
            z-index: 9000;
        }

        .site-header .header-inner {
            display: flex;
            min-height: 92px;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 12px 0;
        }

        .site-header .header-brand {
            display: flex;
            min-width: 0;
            flex: 0 0 150px;
            align-items: center;
        }

        .site-header .header-brand-left {
            justify-content: flex-start;
        }

        .site-header .header-brand-right {
            justify-content: flex-end;
        }

        .site-header .header-brand img {
            display: block;
            width: auto;
            max-width: 100%;
            height: auto;
            max-height: 62px;
            object-fit: contain;
        }

        .site-header .main-menu-top {
            display: block;
            min-width: 0;
            flex: 1;
        }

        .site-header .main-menu {
            float: none;
            margin: 0;
        }

        .site-header .navbar {
            justify-content: center;
        }

        .site-header .nav-item .navigation {
            display: flex;
            float: none;
            align-items: center;
            justify-content: center;
            gap: 2px;
            margin: 0;
            padding: 0;
        }

        .site-header .nav-item .navigation > li {
            margin: 0;
        }

        .site-header .navigation > li > a {
            display: inline-flex;
            min-height: 44px;
            align-items: center;
            gap: 6px;
            padding: 10px 12px;
            border-radius: 7px;
            color: #35545b;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
            transition: color .2s ease, background .2s ease;
        }

        .site-header .navigation > li > a::before {
            display: none;
        }

        .site-header .navigation > li:hover > a,
        .site-header .navigation > li:focus-within > a,
        .site-header .navigation > li.active > a {
            background: #eaf6f3;
            color: #087c78;
        }

        .site-header .navigation > li > a i {
            margin: 0;
            color: inherit;
            font-size: 11px;
        }

        .site-header .nav-menu li .sub-menu {
            top: calc(100% + 4px);
            min-width: 215px;
            padding: 8px;
            border: 1px solid #e5eeeb;
            border-radius: 10px;
            background: #fff;
            box-shadow: 0 16px 35px rgba(23, 59, 70, .14);
        }

        .site-header .nav-menu li:hover > .sub-menu,
        .site-header .nav-menu li:focus-within > .sub-menu {
            opacity: 1;
            visibility: visible;
        }

        .site-header .nav-menu li .sub-menu li {
            margin: 0;
        }

        .site-header .nav-menu li .sub-menu li a {
            padding: 10px 12px;
            border-radius: 6px;
            color: #40575d;
            font-size: 13px;
            font-weight: 500;
            transition: background .2s ease, color .2s ease;
        }

        .site-header .nav-menu li .sub-menu li a:hover,
        .site-header .nav-menu li .sub-menu li.active a {
            padding: 10px 12px;
            background: #eaf6f3;
            color: #087c78;
        }

        .site-header .mobile-nav-center {
            display: none;
        }

        @media (max-width: 1100px) {
            .site-header .header-inner {
                min-height: 80px;
                gap: 12px;
            }

            .site-header .header-brand {
                flex-basis: 130px;
            }

            .site-header .main-menu-top {
                display: none;
            }

            .site-header .mobile-nav-center {
                position: relative;
                display: flex;
                min-width: 48px;
                flex: 1;
                align-items: center;
                justify-content: center;
            }

            .site-header .mobile-nav {
                position: relative;
                z-index: 10;
            }

            .site-header .mobile-nav .slicknav_menu {
                padding: 0;
                background: transparent;
            }

            .site-header .mobile-nav .slicknav_btn {
                display: flex;
                width: 46px;
                height: 46px;
                float: none;
                align-items: center;
                justify-content: center;
                margin: 0;
                border: 1px solid #dce8e4;
                border-radius: 10px;
                background: #f5f9f8;
                box-shadow: none;
            }

            .site-header .mobile-nav .slicknav_menutxt {
                position: absolute;
                width: 1px;
                height: 1px;
                overflow: hidden;
                clip: rect(0, 0, 0, 0);
                white-space: nowrap;
                clip-path: inset(50%);
            }

            .site-header .mobile-nav .slicknav_icon {
                width: 20px;
                height: 16px;
                margin: 0;
            }

            .site-header .mobile-nav .slicknav_icon-bar {
                width: 20px;
                height: 2px;
                margin-top: 4px;
                border-radius: 2px;
                background: #087c78;
                box-shadow: none;
            }

            .site-header .mobile-nav .slicknav_nav {
                position: absolute;
                top: calc(100% + 13px);
                left: 50%;
                width: min(340px, calc(100vw - 32px));
                max-height: calc(100vh - 110px);
                overflow-y: auto;
                transform: translateX(-50%);
                border: 1px solid #e3ece9;
                border-radius: 12px;
                background: #fff;
                box-shadow: 0 18px 42px rgba(23, 59, 70, .18);
                color: #35545b;
            }

            .site-header .mobile-nav .slicknav_nav li {
                border-bottom: 1px solid #edf2f0;
            }

            .site-header .mobile-nav .slicknav_nav li:last-child {
                border-bottom: 0;
            }

            .site-header .mobile-nav .slicknav_nav a,
            .site-header .mobile-nav .slicknav_nav .slicknav_row {
                display: block;
                margin: 0;
                padding: 12px 16px;
                border-radius: 0;
                color: #35545b;
                font-size: 14px;
                font-weight: 600;
                text-decoration: none;
            }

            .site-header .mobile-nav .slicknav_nav a:hover,
            .site-header .mobile-nav .slicknav_nav .slicknav_row:hover {
                background: #eaf6f3;
                color: #087c78;
            }

            .site-header .mobile-nav .slicknav_nav ul {
                margin: 0;
                padding: 0 0 5px 13px;
                background: #f7faf9;
            }

            .site-header .mobile-nav .slicknav_nav ul a {
                padding: 10px 16px;
                font-size: 13px;
                font-weight: 500;
            }

            .site-header .mobile-nav .slicknav_arrow {
                color: #087c78;
            }
        }

        @media (max-width: 480px) {
            .site-header .header-inner {
                min-height: 72px;
                gap: 7px;
            }

            .site-header .header-brand {
                flex-basis: 95px;
            }

            .site-header .header-brand img {
                max-height: 49px;
            }

            .site-header .mobile-nav-center {
                min-width: 44px;
            }
        }
    </style>
</div>
