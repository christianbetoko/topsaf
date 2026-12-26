<div>
    <x-page-head icon="mic" :title="$conference->title" :crumbs="['Conférences et BBS' => route('conferences')]" />
    <section class="section">
        <div class="wrap detail">
            <div class="detail-img">@if ($conference->image)<img src="{{ asset('storage/' . $conference->image) }}" alt="{{ $conference->title }}" fetchpriority="high">@else<x-picto name="mic" />@endif</div>
            <div>
                <h2>À propos de cette rencontre</h2>
                <x-facts :rows="['calendar' => $conference->_date ? \Carbon\Carbon::parse($conference->_date)->translatedFormat('j F Y') : null, 'pin' => $conference->location, 'tag' => $conference->price]" />
                @if ($conference->description)<div class="prose" style="margin-top:24px">{!! nl2br(e($conference->description)) !!}</div>@endif
                <div class="btn-row">
                    @if (! $conference->_date || \Carbon\Carbon::parse($conference->_date)->gte(today()))
                        <a class="btn" href="{{ route('inscription-conference', $conference->slug) }}">S’inscrire</a>
                    @else
                        <a class="btn" href="{{ route('conferences') }}">Voir les prochaines dates</a>
                    @endif
                    <x-share :title="$conference->title" />
                </div>
            </div>
        </div>
    </section>
    @if ($conference->video_url)
        <section class="section section-tint"><div class="wrap narrow"><h2 style="margin-bottom:28px">La conférence en vidéo</h2><x-video :url="$conference->video_url" :title="'Vidéo : ' . $conference->title" /></div></section>
    @endif
    <x-call />
</div>
