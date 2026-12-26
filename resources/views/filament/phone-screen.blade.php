<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Red+Hat+Display:wght@500;700;800&family=Red+Hat+Text:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="{{ asset('assets/css/topsaf.css') }}?v={{ @filemtime(public_path('assets/css/topsaf.css')) }}">
    <style>
        body { padding: 0 0 40px; }
        .screen-bar { display: flex; justify-content: center; padding: 12px; border-bottom: 1px solid var(--line); }
        .screen-img { position: relative; display: grid; place-items: center; overflow: hidden; height: 250px; background: var(--tint); color: var(--blue); font-size: 3.4rem; }
        .screen-img img { width: 100%; height: 100%; object-fit: cover; }
        .screen-img.is-pack img { object-fit: contain; padding: 18px; }
        .screen-text { padding: 24px 18px 0; overflow-wrap: anywhere; }
        .screen-text h1 { font-size: 1.9rem; }
        .screen-text .btn { width: 100%; margin-top: 24px; }
        .screen-text .duo { margin-top: 28px; }
        .screen-text .duo > div { padding: 24px; border-radius: 24px; }
        .slogan { margin-top: 8px; color: var(--green-text); font-weight: 700; }
        a { pointer-events: none; }
    </style>
</head>
<body>
    <div class="screen-bar"><img src="{{ asset('assets/img/topsaf.svg') }}" alt="" width="42" height="42"></div>
    <div @class(['screen-img', 'is-pack' => $pack])>
        @if ($image)<img src="{{ $image }}" alt="">@else<x-picto :name="$icon" />@endif
        @if ($tag)<span class="tag">{{ $tag }}</span>@endif
    </div>
    <div class="screen-text">
        <h1>{{ $title }}</h1>
        @if ($slogan)<p class="slogan">{{ $slogan }}</p>@endif
        @if ($price)<p class="price" style="margin-top:12px">{{ $price }}</p>@endif
        @if ($lead)<p class="lead" style="margin-top:14px">{{ $lead }}</p>@endif
        <x-facts :rows="$facts" />
        @if (filled($html))<div class="prose" style="margin-top:20px">{{ \App\Support\PageContent::prose($html) }}</div>@endif
        @if ($mission || $vision)<div class="duo">@if ($mission)<div><h2>Notre mission</h2><p>{{ $mission }}</p></div>@endif @if ($vision)<div><h2>Notre vision</h2><p>{{ $vision }}</p></div>@endif</div>@endif
        @if ($button)<span class="btn">{{ $button }}</span>@endif
    </div>
</body>
</html>
