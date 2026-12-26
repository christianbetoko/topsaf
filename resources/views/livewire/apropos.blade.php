@php($page = \App\Support\Pages::get('about'))
<div>
    <x-page-head :page="$page" />
    <section class="section">
        <div class="wrap split">
            <x-collage :big="$page->photoOf('intro_photo')" :small="$page->photoOf('intro_photo_2')" />
            <div>
                <h2>{{ $enterprise?->name ?: 'TOP SANTÉ FUKANG' }}</h2>
                @if ($enterprise?->slogan)<p class="slogan">{{ $enterprise->slogan }}</p>@endif
                @if ($enterprise?->about)<p class="lead" style="margin-top:14px">{{ $enterprise->about }}</p>@endif
                <div class="prose split-text">{{ $page->html('intro_html') }}</div>
            </div>
        </div>
    </section>
    @if ($enterprise?->description)
        <section class="section section-tint"><div class="wrap narrow"><div class="prose">{{ \App\Support\PageContent::prose($enterprise->description) }}</div></div></section>
        <div style="height:clamp(56px, 7vw, 100px)"></div>
    @endif
    <x-mission :enterprise="$enterprise" />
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
