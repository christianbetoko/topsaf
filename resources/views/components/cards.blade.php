@props(['title' => null, 'text' => null, 'items' => [], 'look' => 'cards', 'tint' => false])
{{-- Liste d'éléments, trois présentations : cards (cartes), rows (titre à gauche, lignes à droite), panel (panneau bleu) --}}
@if ($title || $items)
    <section @class(['section', 'section-tint' => $tint, 'section-'.$look])>
        <div class="wrap"><div class="{{ $look }}-in">
            @if ($look === 'panel')<x-arcs />@endif
            @if ($title)<div class="section-head"><h2>{{ $title }}</h2>@if ($text)<p class="lead">{{ $text }}</p>@endif</div>@endif
            <ul class="{{ $look }}-list" data-count="{{ count($items) }}">
                @foreach ($items as $item)
                    @php($url = \App\Support\PageContent::link($item['url'] ?? null))
                    <li class="reveal">
                        <x-badge-icon :name="$item['icon'] ?? 'leaf'" />
                        <div><h3>@if ($url)<a href="{{ $url }}">{{ $item['title'] ?? '' }}</a>@else{{ $item['title'] ?? '' }}@endif</h3>
                        @if (filled($item['text'] ?? null))<p>{{ $item['text'] }}</p>@endif</div>
                    </li>
                @endforeach
            </ul>
        </div></div>
    </section>
@endif
