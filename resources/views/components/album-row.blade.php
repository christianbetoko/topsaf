@props(['title' => null])
@php($albums = \App\Support\Gallery::albums()->take(3))
@if ($title && $albums->isNotEmpty())
    <section class="section section-tint"><div class="wrap">
        <div class="section-head section-head-row"><h2>{{ $title }}</h2><a class="btn btn-line" href="{{ route('photos') }}"><x-picto name="photo" />Galerie photos</a></div>
        <div class="grid albums">@foreach ($albums as $album)<x-album :album="$album" level="h3" />@endforeach</div>
    </div></section>
@endif
