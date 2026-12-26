@extends('filament.exports.layout')
@section('summary'){{ $rows->count() }} {{ $rows->count() > 1 ? 'lignes' : 'ligne' }}{{ $period ? ', '.$period : '' }}.@endsection
@section('body')
    @if ($rows->isEmpty())
        <p class="empty">Aucune donnée à exporter.</p>
    @else
        <table class="list">
            <thead><tr><th>N°</th>@foreach ($columns as $label => $value)<th>{{ $label }}</th>@endforeach</tr></thead>
            <tbody>@foreach ($rows as $row)<tr><td>{{ $loop->iteration }}</td>@foreach ($columns as $value)<td>{{ $value($row) }}</td>@endforeach</tr>@endforeach</tbody>
        </table>
    @endif
@endsection
