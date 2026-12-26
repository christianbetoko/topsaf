@props(['page'])
@php($others = $page->explore())
@if ($others)
    <section class="section explore">
        <div class="wrap">
            <h2>{{ \App\Support\Pages::get('commun')->text('explore_title') }}</h2>
            <div class="explore-list">
                @foreach ($others as $other)
                    <a class="tile reveal" href="{{ $other->url() }}"><img src="{{ $other->image() }}" alt="" loading="lazy"><span class="tile-text"><x-badge-icon :name="$other->icon()" /><strong>{{ $other->title() }}</strong>@if ($other->lead())<span>{{ $other->lead() }}</span>@endif</span></a>
                @endforeach
            </div>
        </div>
    </section>
@endif
