@php($page = \App\Support\Pages::get('photos'))
<div>
    <x-page-head :page="$page" />
    <section class="section">
        <div class="wrap">
            @if ($page->text('list_title'))<div class="section-head"><h2>{{ $page->text('list_title') }}</h2>@if ($page->text('list_text'))<p class="lead">{{ $page->text('list_text') }}</p>@endif</div>@endif
            @if ($albums->isNotEmpty())
                <div class="grid albums">
                    @foreach ($albums as $album)<x-album :album="$album" />@endforeach
                </div>
            @else
                <x-empty title="Aucun album publié">Les photos de nos événements apparaîtront ici.</x-empty>
            @endif
        </div>
    </section>
    <x-ending :page="$page" />
</div>
