{{-- Chiffres publiés dans l'administration --}}
@php($stats = \App\Models\Stat::where('is_active', true)->get()->sortByDesc(fn ($stat) => $stat->shown())->filter(fn ($stat) => $stat->shown() > 0)->take(5))
@if ($stats->isNotEmpty())
    <section {{ $attributes->class('figures wrap') }} aria-label="Top Santé Fukang en chiffres">
        <x-arcs />
        <ul class="stats">
            @foreach ($stats as $stat)
                @php($label = \Illuminate\Support\Str::ascii(mb_strtolower($stat->name)))
                @php($icon = collect(['form' => 'cap', 'membre' => 'users', 'client' => 'users', 'voiture' => 'car', 'prix' => 'gift', 'conf' => 'mic', 'bbs' => 'mic', 'produit' => 'bottle', 'adresse' => 'pin', 'pays' => 'pin'])->first(fn ($icon, $word) => str_contains($label, $word), 'heart'))
                <li><x-picto :name="$icon" /><b><span data-up="{{ $stat->shown() }}">{{ number_format($stat->shown(), 0, ',', "\u{202f}") }}</span>@if (! $stat->source)+@endif</b><span>{{ $stat->name }}</span></li>
            @endforeach
        </ul>
    </section>
@endif
