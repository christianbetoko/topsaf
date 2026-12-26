@php($page = \App\Support\Pages::get('testimolnials'))
<div>
    <x-page-head :page="$page" />
    <section class="section">
        <div class="wrap">
            @if ($page->text('list_title'))<div class="section-head"><h2>{{ $page->text('list_title') }}</h2>@if ($page->text('list_text'))<p class="lead">{{ $page->text('list_text') }}</p>@endif</div>@endif
            @if ($temoignages->count())
                <div class="grid">
                    @foreach ($temoignages as $temoignage)
                        <article class="quote" wire:key="temoignage-{{ $temoignage->id }}">
                            <blockquote>« {{ trim($temoignage->content) }} »</blockquote>
                            @if ($temoignage->youtube_url)<x-video :url="$temoignage->youtube_url" :title="'Témoignage de ' . $temoignage->name" />@endif
                            <div class="who">
                                @if ($temoignage->image)<img src="{{ asset('storage/' . $temoignage->image) }}" alt="" loading="lazy">@else<i class="fa fa-user" aria-hidden="true"></i>@endif
                                <div><strong>{{ $temoignage->name }}</strong><span>{{ collect([$temoignage->job, $temoignage->company])->filter()->implode(', ') }}</span></div>
                            </div>
                            @php($links = array_filter(['Facebook' => ['fa-facebook', $temoignage->facebook], 'X' => ['fa-twitter', $temoignage->twitter], 'LinkedIn' => ['fa-linkedin', $temoignage->linkedin], 'Instagram' => ['fa-instagram', $temoignage->instagram], 'TikTok' => ['fa-music', $temoignage->tiktok], 'YouTube' => ['fa-youtube-play', $temoignage->youtube], 'Site web' => ['fa-globe', $temoignage->website]], fn ($link) => filled($link[1])))
                            @if ($links)
                                <div class="socials">
                                    @foreach ($links as $label => [$icon, $url])<a href="{{ $url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $label }} de {{ $temoignage->name }}"><i class="fa {{ $icon }}" aria-hidden="true"></i></a>@endforeach
                                </div>
                            @endif
                        </article>
                    @endforeach
                </div>
                {{ $temoignages->links() }}
            @else
                <x-empty title="Aucun témoignage pour le moment">Vous avez participé à une activité ? Racontez-nous votre expérience.</x-empty>
            @endif
        </div>
    </section>
    <x-part :page="$page" name="share" look="panel" />
    <x-ending :page="$page" />
</div>
