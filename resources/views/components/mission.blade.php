@props(['enterprise'])
{{-- Mission et vision saisies dans « Entreprise » --}}
@php($about = \App\Support\Pages::get('about'))
@if ($enterprise?->mission || $enterprise?->vision)
    <section {{ $attributes->class('wrap duo') }}>
        @if ($enterprise->mission)<div class="reveal"><x-arcs /><x-badge-icon name="target" /><h2>{{ $about->text('mission_title') }}</h2><p>{{ $enterprise->mission }}</p></div>@endif
        @if ($enterprise->vision)<div class="reveal"><x-arcs /><x-badge-icon name="eye" /><h2>{{ $about->text('vision_title') }}</h2><p>{{ $enterprise->vision }}</p></div>@endif
    </section>
@endif
