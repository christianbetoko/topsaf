@props(['title', 'url', 'image' => null, 'icon' => 'leaf', 'tag' => null, 'pack' => false, 'level' => 'h2'])
<article {{ $attributes->class(['card', 'reveal', 'card-pack' => $pack]) }}>
    <div class="card-img">
        @if ($image)
            <img src="{{ asset('storage/' . $image) }}" alt="" loading="lazy">
        @else
            <x-picto :name="$icon" />
        @endif
        @if ($tag)<span class="tag">{{ $tag }}</span>@endif
    </div>
    <div class="card-body">
        <{{ $level }}><a href="{{ $url }}">{{ $title }}</a></{{ $level }}>
        {{ $slot }}
    </div>
</article>
