@props(['big', 'small' => null])
{{-- Grande photo ronde dans les arcs du logo, petite photo posée devant --}}
<div class="collage reveal" aria-hidden="true">
    <x-arcs /><img class="collage-big" src="{{ $big }}" alt="" loading="lazy">
    @if ($small)<img class="collage-small" src="{{ $small }}" alt="" loading="lazy">@endif
</div>
