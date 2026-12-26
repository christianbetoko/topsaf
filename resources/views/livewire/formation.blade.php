@php($dates = collect([$formation->start_date, $formation->end_date])->filter()->map(fn ($date) => \Carbon\Carbon::parse($date)->translatedFormat('j F Y'))->implode(' – '))
<div>
    <x-page-head icon="cap" :title="$formation->title" :crumbs="['Formations' => route('formations')]" :lead="$formation->subtitle" />
    <section class="section">
        <div class="wrap detail">
            <div class="detail-img">@if ($formation->image)<img src="{{ asset('storage/' . $formation->image) }}" alt="{{ $formation->title }}" fetchpriority="high">@else<x-picto name="cap" />@endif</div>
            <div>
                <h2>À propos de cette formation</h2>
                <x-facts :rows="['calendar' => $dates, 'clock' => $formation->duration, 'pin' => $formation->location, 'user' => $formation->instructor, 'tag' => $formation->price, 'check' => $formation->code ? 'Code ' . $formation->code : null]" />
                @if ($formation->description)<div class="prose" style="margin-top:24px">{!! nl2br(e($formation->description)) !!}</div>@endif
                <div class="btn-row"><a class="btn" href="{{ route('inscription-formation', $formation->slug) }}">S’inscrire</a><x-share :title="$formation->title" /></div>
            </div>
        </div>
    </section>
    @if ($formation->video_url)
        <section class="section section-tint"><div class="wrap narrow"><h2 style="margin-bottom:28px">La formation en vidéo</h2><x-video :url="$formation->video_url" :title="'Présentation de ' . $formation->title" /></div></section>
    @endif
    <x-call />
</div>
