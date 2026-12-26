@props(['code', 'title', 'reload' => false])
{{-- Autonome : ni base de données, ni session, ni Livewire, pour s'afficher même pendant une panne --}}
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
@php($home = app()->getLocale() === 'en' ? '/en' : '/')
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script>try { document.documentElement.dataset.theme = localStorage.getItem('topsaf-theme') === 'dark' ? 'dark' : 'light'; } catch (e) {}</script>
    <meta name="robots" content="noindex">
    <title>{{ $title }} - TOP SANTÉ FUKANG</title>
    <link rel="icon" type="image/svg+xml" href="/assets/img/topsaf.svg">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Red+Hat+Display:wght@500;700;800&family=Red+Hat+Text:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="/assets/css/topsaf.css?v={{ @filemtime(public_path('assets/css/topsaf.css')) }}">
</head>
<body class="oops">
    <header class="top"><div class="wrap top-in"><a class="brand" href="{{ $home }}" aria-label="TOP SANTÉ FUKANG, accueil"><img src="/assets/img/topsaf.svg" alt="" width="64" height="64"></a><a class="brand brand-right" href="{{ $home }}" aria-label="Fukang Healthcare, accueil" style="margin-left:auto"><img src="/assets/img/fukang.svg" alt="" width="96" height="55"></a></div></header>
    <main class="wrap oops-in">
        <div>
            <h1>{{ $title }}</h1>
            <p class="lead">{{ $slot }}</p>
            <div class="btn-row">
                @if ($reload)<a class="btn" href="">Réessayer</a><a class="btn btn-line" href="{{ $home }}">Retour à l’accueil</a>
                @else<a class="btn" href="{{ $home }}">Retour à l’accueil</a><a class="btn btn-line" href="{{ rtrim($home, '/') }}/contact">Nous contacter</a>@endif
            </div>
        </div>
        <div class="oops-ring"><x-arcs /><b>{{ $code }}</b></div>
    </main>
</body>
</html>
