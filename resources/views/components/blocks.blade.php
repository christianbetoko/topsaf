@props(['page', 'place'])
{{-- Sections composées dans l'administration --}}
@foreach ($page->blocks($place) as $block)
    @php($d = $block['data'])
    @php($tint = ($d['tone'] ?? '') === 'tint')
    @php($title = $d['title'] ?? null)
    @php($link = \App\Support\PageContent::link($d['url'] ?? null))
    @switch($block['type'])
        @case('text')
            <section @class(['section', 'section-tint' => $tint])><div class="wrap block-text">@if ($title)<h2>{{ $title }}</h2>@endif<div class="prose">{{ \App\Support\PageContent::rich($d['html'] ?? '') }}@if ($link && filled($d['button'] ?? null))<div class="btn-row"><a class="btn" href="{{ $link }}">{{ $d['button'] }}</a></div>@endif</div></div></section>
            @break
        @case('photo')
            <section @class(['section', 'section-tint' => $tint])><div @class(['wrap', 'split', 'is-flipped' => ($d['side'] ?? '') === 'right'])>
                @if (filled($d['image'] ?? null))<x-collage :big="asset('storage/'.$d['image'])" />@endif
                <div>@if ($title)<h2>{{ $title }}</h2>@endif<div class="prose split-text">{{ \App\Support\PageContent::rich($d['html'] ?? '') }}</div>@if ($link && filled($d['button'] ?? null))<div class="btn-row"><a class="btn" href="{{ $link }}">{{ $d['button'] }}</a></div>@endif</div>
            </div></section>
            @break
        @case('cards')
            <x-cards :title="$title" :text="$d['text'] ?? null" :items="$d['items'] ?? []" :look="in_array($d['look'] ?? '', ['cards', 'rows', 'panel'], true) ? $d['look'] : 'cards'" :tint="$tint" />
            @break
        @case('steps')
            <x-steps :title="$title" :steps="$d['items'] ?? []" :photo="filled($d['image'] ?? null) ? asset('storage/'.$d['image']) : null" :tint="$tint" />
            @break
        @case('faq')
            <section @class(['section', 'section-tint' => $tint])><div class="wrap narrow faq">@if ($title)<h2 class="block-title">{{ $title }}</h2>@endif @foreach ($d['items'] ?? [] as $item)<details><summary>{{ $item['title'] ?? '' }}</summary><div class="prose">{{ \App\Support\PageContent::rich($item['html'] ?? '') }}</div></details>@endforeach</div></section>
            @break
        @case('gallery')
            <section @class(['section', 'section-tint' => $tint])><div class="wrap">@if ($title)<h2 class="block-title">{{ $title }}</h2>@endif<div class="gallery">@foreach ((array) ($d['images'] ?? []) as $image)<button type="button" data-zoom="{{ asset('storage/'.$image) }}" data-caption="{{ $title }}" aria-label="Agrandir la photo {{ $loop->iteration }}"><img src="{{ asset('storage/'.$image) }}" alt="" loading="lazy"></button>@endforeach</div></div></section>
            @break
        @case('video')
            <section @class(['section', 'section-tint' => $tint])><div class="wrap narrow">@if ($title)<h2 class="block-title">{{ $title }}</h2>@endif<x-video :url="$d['video'] ?? ''" :title="$title ?? 'Vidéo'" /></div></section>
            @break
        @case('quote')
            <section @class(['section', 'section-tint' => $tint])><figure class="wrap narrow big-quote"><blockquote>« {{ $d['text'] ?? '' }} »</blockquote>@if (filled($d['author'] ?? null))<figcaption>{{ $d['author'] }}</figcaption>@endif</figure></section>
            @break
    @endswitch
@endforeach
