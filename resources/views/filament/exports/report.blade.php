@extends('filament.exports.layout')
@php
    use App\Support\Figures;
    $lines = ['visites' => 'Pages vues', 'visiteurs' => 'Visiteurs (un par jour)', 'messages' => 'Messages reçus', 'formations' => 'Inscriptions aux formations', 'conferences' => 'Inscriptions aux conférences', 'abonnes' => 'Nouveaux abonnés'];
    $number = fn ($value) => number_format($value, 0, ',', ' ');
    $visits = Figures::series('visites', $days);
    $top = max(1, $visits->max());
    $width = 100 / max(1, $visits->count());
@endphp
@section('css')
    <style>
        .plot { width: 100%; border-collapse: collapse; border-bottom: 1px solid #9fb2cf; }
        .plot td { height: 110px; padding: 0 1px; vertical-align: bottom; }
        .plot div { background: #0348ad; }
        .ends { width: 100%; color: #56647e; font-size: 8px; }
        .bar { height: 9px; margin-top: 3px; background: #0348ad; }
    </style>
@endsection
@section('summary'){{ $period }}.@endsection
@section('body')
    <h2>Activité du site</h2>
    <table class="list">
        <thead><tr><th>Indicateur</th><th class="num">Période</th><th class="num">Période précédente</th><th class="num">Écart</th></tr></thead>
        <tbody>@foreach ($lines as $what => $label)@php([$now, $before] = Figures::compare($what, $days))<tr><td>{{ $label }}</td><td class="num"><strong>{{ $number($now) }}</strong></td><td class="num">{{ $number($before) }}</td><td class="num">{{ $now > $before ? '+' : '' }}{{ $number($now - $before) }}</td></tr>@endforeach</tbody>
    </table>

    <h2>Pages vues {{ $days > 92 ? 'par mois' : 'par jour' }} (maximum : {{ $number($visits->max()) }})</h2>
    <table class="plot"><tr>@foreach ($visits as $value)<td width="{{ $width }}%"><div style="height: {{ round(105 * $value / $top) }}px"></div></td>@endforeach</tr></table>
    <table class="ends"><tr><td>{{ $visits->keys()->first() }}</td><td style="text-align:right">{{ $visits->keys()->last() }}</td></tr></table>

    <h2>En ligne aujourd’hui</h2>
    <table class="list"><tbody>@foreach (array_chunk(Figures::published(), 2, true) as $pair)<tr>@foreach ($pair as $label => $value)<td width="38%">{{ $label }}</td><td class="num" width="12%"><strong>{{ $number($value) }}</strong></td>@endforeach</tr>@endforeach</tbody></table>

    @foreach (['Inscrits par activité' => Figures::registrationsByActivity(), 'Produits par catégorie' => Figures::productsByCategory(), 'Pages les plus vues' => Figures::topPages($days), 'Villes les plus représentées' => Figures::addressesByCity()] as $heading => $rows)
        @if ($rows->isNotEmpty())
            <h2>{{ $heading }}</h2>
            <table class="list"><tbody>@foreach ($rows as $label => $value)<tr><td width="42%">{{ $label }}</td><td class="num" width="8%"><strong>{{ $value }}</strong></td><td><div class="bar" style="width: {{ round(100 * $value / $rows->max()) }}%"></div></td></tr>@endforeach</tbody></table>
        @endif
    @endforeach
@endsection
