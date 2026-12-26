<div>
    <x-page-head title="Qui sommes-nous" lead="Santé, formation et entrepreneuriat en République démocratique du Congo." icon="users" />
    <section class="section">
        <div class="wrap photo-split">
            <img class="reveal" src="{{ asset('assets/img/photos/laureats.webp') }}" alt="Remise de prix à des lauréats en toge lors d’une conférence BBS" loading="lazy">
            <div>
                <h2>{{ $enterprise->name ?? 'TOP SANTÉ FUKANG' }}</h2>
                @if ($enterprise?->about)<p class="lead" style="margin-top:14px">{{ $enterprise->about }}</p>@endif
                <ul class="pillars">
                    @foreach (['heart' => 'Santé physique', 'coins' => 'Santé financière', 'rocket' => 'Entrepreneuriat', 'target' => 'Développement personnel'] as $icon => $text)<li><x-badge-icon :name="$icon" />{{ $text }}</li>@endforeach
                </ul>
            </div>
        </div>
    </section>
    @if ($enterprise?->mission || $enterprise?->vision)
        <section class="section section-tint">
            <div class="wrap pair">
                @if ($enterprise->mission)<div class="reveal"><x-badge-icon name="target" /><h2>Notre mission</h2><p>{{ $enterprise->mission }}</p></div>@endif
                @if ($enterprise->vision)<div class="reveal"><x-badge-icon name="eye" /><h2>Notre vision</h2><p>{{ $enterprise->vision }}</p></div>@endif
            </div>
        </section>
    @endif
    <section class="section">
        <div class="wrap">
            <div class="section-head"><h2>Notre parcours</h2></div>
            <x-dates />
            @if ($enterprise?->description)
                <details class="more"><summary><span>Lire la présentation complète</span></summary><div class="prose narrow">{!! $enterprise->description !!}</div></details>
            @endif
        </div>
    </section>
    <x-call title="Venez nous rencontrer" />
</div>
