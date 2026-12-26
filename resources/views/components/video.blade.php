@props(['url', 'title'])
{{-- Lien YouTube ou Vimeo, ou identifiant YouTube --}}
@php
    $url = trim((string) $url);
    $embed = null;
    if (preg_match('~(?:youtu\.be/|youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/))([A-Za-z0-9_-]{11})~i', $url, $m) || preg_match('/^([A-Za-z0-9_-]{11})$/', $url, $m)) {
        $embed = 'https://www.youtube-nocookie.com/embed/'.$m[1].'?rel=0';
    } elseif (preg_match('~vimeo\.com/(?:video/)?(\d+)~i', $url, $m)) {
        $embed = 'https://player.vimeo.com/video/'.$m[1];
    }
@endphp
@if ($embed)
    <div {{ $attributes->class('video') }}><iframe src="{{ $embed }}" title="{{ $title }}" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe></div>
@elseif (preg_match('~^https?://~i', $url))
    <p><a class="link" href="{{ $url }}" target="_blank" rel="noopener noreferrer">Ouvrir la vidéo</a></p>
@endif
