@php($number = fn ($value) => number_format((float) $value, 0, ',', "\u{202f}"))
<x-filament-panels::page>
    <div style="max-width: 18rem;">
        <x-filament::input.wrapper>
            <x-filament::input.select wire:model.live="periode" aria-label="Période">
                @foreach (\App\Support\Figures::PERIODS as $value => $label)<option value="{{ $value }}">{{ $label }}</option>@endforeach
            </x-filament::input.select>
        </x-filament::input.wrapper>
    </div>

    <div style="display: grid; gap: 1.25rem; grid-template-columns: repeat(auto-fit, minmax(min(100%, 15rem), 1fr));">
        @foreach ($cards as $card)
            <x-filament::section>
                <p class="text-sm text-gray-500 dark:text-gray-400">{{ $card['label'] }}</p>
                <p class="text-gray-950 dark:text-white" style="margin-top: .25rem; font-size: 2rem; font-weight: 700; line-height: 1.2;">{{ $number($card['period'][0]) }}</p>
                <p class="text-sm text-gray-500 dark:text-gray-400" style="margin-top: .35rem;">Période précédente : {{ $number($card['period'][1]) }}</p>
                <p class="text-sm text-gray-500 dark:text-gray-400">Depuis le début : {{ $number($card['total']) }}</p>
            </x-filament::section>
        @endforeach
    </div>

    <x-filament::section>
        <x-slot name="heading">Pages vues {{ $days > 92 ? 'par mois' : 'par jour' }}</x-slot>
        <x-slot name="description">Maximum : {{ $number($daily->max()) }}</x-slot>
        <div role="img" aria-label="Pages vues du {{ $daily->keys()->first() }} au {{ $daily->keys()->last() }}" style="display: flex; align-items: flex-end; gap: 2px; height: 11rem;">
            @foreach ($daily as $label => $value)
                <div title="{{ $label }} : {{ $number($value) }}" style="flex: 1; display: flex; align-items: flex-end; height: 100%;"><div style="width: 100%; height: {{ $value ? max(2, round(100 * $value / max(1, $daily->max()))) : 0 }}%; border-radius: 4px 4px 0 0; background: #2a6fdb;"></div></div>
            @endforeach
        </div>
        <div class="text-sm text-gray-500 dark:text-gray-400" style="display: flex; justify-content: space-between; margin-top: .5rem;"><span>{{ $daily->keys()->first() }}</span><span>{{ $daily->keys()->last() }}</span></div>
    </x-filament::section>

    <div style="display: grid; gap: 1.5rem; grid-template-columns: repeat(auto-fit, minmax(min(100%, 24rem), 1fr));">
        @foreach (['Pages les plus vues' => [$pages, 'Le détail par page se remplit à partir de la mise en service de ce suivi.'], 'Inscriptions par activité (depuis le début)' => [$activities, 'Aucune inscription pour le moment.']] as $heading => [$rows, $empty])
            <x-filament::section>
                <x-slot name="heading">{{ $heading }}</x-slot>
                @forelse ($rows as $label => $value)
                    <div style="margin-bottom: .9rem;">
                        <div class="text-sm text-gray-950 dark:text-white" style="display: flex; justify-content: space-between; gap: 1rem;"><span style="overflow-wrap: anywhere;">{{ $label }}</span><strong>{{ $number($value) }}</strong></div>
                        <div style="height: 6px; margin-top: .3rem; border-radius: 3px; background: rgb(128 140 160 / .18);"><div style="width: {{ round(100 * $value / max(1, $rows->max())) }}%; height: 100%; border-radius: 3px; background: #2a6fdb;"></div></div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $empty }}</p>
                @endforelse
            </x-filament::section>
        @endforeach
    </div>
</x-filament-panels::page>
