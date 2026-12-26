@props(['album', 'level' => 'h2'])
@php($count = $album['photos']->count())
<article class="card album reveal">
    <div class="stack">
        @foreach ($album['photos']->take(3)->reverse() as $photo)<img src="{{ asset('storage/' . $photo['image']) }}" alt="" loading="lazy">@endforeach
        <span class="tag"><x-picto name="photo" />{{ $count }} photo{{ $count > 1 ? 's' : '' }}</span>
    </div>
    <div class="card-body">
        <{{ $level }}><a href="{{ route('album', $album['slug']) }}">{{ $album['title'] }}</a></{{ $level }}>
        @if ($album['date'])<p class="muted">{{ $album['date']->translatedFormat('j F Y') }}</p>@endif
    </div>
</article>
