@props(['title', 'steps' => [], 'photo' => null, 'tint' => false])
@if ($title && $steps)
    <section @class(['section', 'section-tint' => $tint])>
        <div class="wrap way">
            <div><h2>{{ $title }}</h2>
                <ol class="way-list">@foreach ($steps as $step)<li><x-badge-icon :name="$step['icon'] ?? 'check'" /><div><h3>{{ $step['title'] ?? '' }}</h3>@if (filled($step['text'] ?? null))<p>{{ $step['text'] }}</p>@endif</div></li>@endforeach</ol>
                {{ $slot }}
            </div>
            @if ($photo)<div class="way-photo reveal"><img src="{{ $photo }}" alt="" loading="lazy"><x-arcs /></div>@endif
        </div>
    </section>
@endif
