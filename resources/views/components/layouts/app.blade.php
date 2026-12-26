@php
    $current = \App\Support\Pages::current();
    $pageTitle = $current?->seoTitle() ?? $title ?? 'TOP SANTÉ FUKANG';
    $pageDescription = $current?->seoDescription() ?? $description ?? 'Santé, formation et entrepreneuriat en République démocratique du Congo : produits naturels Fukang, programmes de formation, conférences et adresses.';
    $pageImage = $image ?? $current?->image() ?? asset('assets/img/photos/public-bbs-large.webp');
    $version = fn ($file) => asset($file).'?v='.filemtime(public_path($file));
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script>try { document.documentElement.dataset.theme = localStorage.getItem('topsaf-theme') === 'dark' ? 'dark' : 'light'; } catch (e) {}</script>
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <meta name="author" content="Christian Betoko">
    <meta name="theme-color" content="#0348ad">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="alternate" hreflang="fr" href="{{ \App\Http\Middleware\SiteLanguage::urlFor('fr') }}">
    <link rel="alternate" hreflang="en" href="{{ \App\Http\Middleware\SiteLanguage::urlFor('en') }}">
    <meta property="og:site_name" content="TOP SANTÉ FUKANG">
    <meta property="og:locale" content="{{ app()->getLocale() === 'en' ? 'en_US' : 'fr_CD' }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:image" content="{{ $pageImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/img/topsaf.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Red+Hat+Display:wght@500;700;800&family=Red+Hat+Text:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ $version('assets/css/topsaf.css') }}">
    @livewireStyles
</head>
<body>
    <a class="skip" href="#contenu">Aller au contenu</a>
    <livewire:components.header />
    <main id="contenu">{{ $slot }}</main>
    <livewire:components.footer />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ $version('assets/js/topsaf.js') }}"></script>
    @livewireScripts
</body>
</html>
