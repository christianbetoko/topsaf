@props(['page', 'name', 'flip' => false, 'tint' => false])
{{-- Texte et photos d'une partie : champs « name »_title, _html ou _text, _photo, _photo_2 --}}
@php($title = $page->text($name.'_title'))
@if ($title)
    <section @class(['section', 'section-tint' => $tint])>
        <div @class(['wrap', 'split', 'is-flipped' => $flip])>
            <x-collage :big="$page->photoOf($name.'_photo')" :small="$page->photoOf($name.'_photo_2')" />
            <div>
                <h2>{{ $title }}</h2>
                <div class="prose split-text">@if ($page->html($name.'_html')){{ $page->html($name.'_html') }}@elseif ($page->text($name.'_text'))<p>{{ $page->text($name.'_text') }}</p>@endif</div>
                {{ $slot }}
            </div>
        </div>
    </section>
@endif
