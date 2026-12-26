@php($page = \App\Support\Pages::get('about'))
<div>
    <x-page-head :page="$page" />
    <section class="section">
        <div class="wrap split">
            <x-collage :big="$page->photoOf('intro_photo')" :small="$page->photoOf('intro_photo_2')" />
            <div>
                <h2>{{ $enterprise->name ?? 'TOP SANTÉ FUKANG' }}</h2>
                @if ($enterprise?->about)<p class="lead" style="margin-top:14px">{{ $enterprise->about }}</p>@endif
                <div class="prose split-text">{{ $page->html('intro_html') }}</div>
                @if ($enterprise?->description)
                    <details class="more"><summary><span>Lire la présentation complète</span></summary><div class="prose">{!! $enterprise->description !!}</div></details>
                @endif
            </div>
        </div>
    </section>
    @if ($enterprise?->mission || $enterprise?->vision)
        <section class="wrap duo">
            @if ($enterprise->mission)<div class="reveal"><x-arcs /><x-badge-icon name="target" /><h2>{{ $page->text('mission_title') }}</h2><p>{{ $enterprise->mission }}</p></div>@endif
            @if ($enterprise->vision)<div class="reveal"><x-arcs /><x-badge-icon name="eye" /><h2>{{ $page->text('vision_title') }}</h2><p>{{ $enterprise->vision }}</p></div>@endif
        </section>
    @endif
    <x-part :page="$page" name="work" />
    <x-figures />
    <x-part :page="$page" name="values" look="rows" />
    <section class="section section-tint">
        <div class="wrap">
            <div class="section-head section-head-row"><h2>{{ $page->text('dates_title') }}</h2><a class="btn btn-line" href="{{ route('history') }}">Lire notre histoire</a></div>
            <x-dates />
        </div>
    </section>
    <x-ending :page="$page" />
</div>
