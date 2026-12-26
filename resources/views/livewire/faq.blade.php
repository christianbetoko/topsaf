@php($page = \App\Support\Pages::get('faq'))
@php($groups = $page->list('groups'))
<div>
    <x-page-head :page="$page" />
    <section class="section">
        <div class="wrap legal">
            <nav class="legal-nav" aria-label="Thèmes">@foreach ($groups as $group)<a href="#theme-{{ $loop->iteration }}"><x-badge-icon :name="$group['icon'] ?? 'chat'" />{{ $group['title'] ?? '' }}</a>@endforeach</nav>
            <div class="faq">
                @foreach ($groups as $group)
                    <div class="faq-group" id="theme-{{ $loop->iteration }}">
                        <h2>{{ $group['title'] ?? '' }}</h2>
                        @foreach ($group['items'] ?? [] as $item)
                            <details @if ($loop->first && $loop->parent->first) open @endif><summary>{{ $item['title'] ?? '' }}</summary><div class="prose">{{ \App\Support\PageContent::rich($item['html'] ?? '') }}</div></details>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <x-ending :page="$page" />
</div>
