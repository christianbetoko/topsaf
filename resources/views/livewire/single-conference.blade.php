@php($page = \App\Support\Pages::get('conferences'))
<div>
    <x-page-head :page="$page" :title="$conference->title" :crumbs="[$page->title() => route('conferences')]" />
    <section class="section">
        <div class="wrap detail">
            <div class="detail-img">@if ($conference->image)<img src="{{ asset('storage/' . $conference->image) }}" alt="{{ $conference->title }}" fetchpriority="high">@else<x-picto name="mic" />@endif</div>
            <div>
                <h2>{{ $page->text('detail_title') }}</h2>
                @if ($conference->countdown())<p @class(['due', 'is-past' => $conference->isPast()])>{{ $conference->countdown() }}</p>@endif
                <x-facts :rows="['calendar' => $conference->dateLabel(), 'pin' => $conference->location, 'tag' => $conference->price]" />
                @if ($conference->description)<div class="prose" style="margin-top:24px">{{ \App\Support\PageContent::prose($conference->description) }}</div>@endif
                <div class="btn-row">
                    @if (! $conference->isPast())
                        <a class="btn" href="{{ route('inscription-conference', $conference->slug) }}">S’inscrire</a>
                        <x-whatsapp :message="'Bonjour, je souhaite des informations sur : ' . $conference->title" />
                    @else
                        <a class="btn" href="{{ route('conferences') }}">Voir les prochaines dates</a>
                    @endif
                    <x-share :title="$conference->title" />
                </div>
            </div>
        </div>
    </section>
    @if ($conference->video_url)
        <section class="section section-tint"><div class="wrap narrow"><h2 style="margin-bottom:28px">{{ $page->text('video_title') }}</h2><x-video :url="$conference->video_url" :title="'Vidéo : ' . $conference->title" /></div></section>
    @endif
    <x-part :page="$page" name="day" look="panel" />
    <x-ending :page="$page" />
</div>
