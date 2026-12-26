@props(['rows' => []])
@php($rows = array_filter($rows, 'filled'))
@if ($rows)
    <ul class="facts">@foreach ($rows as $icon => $value)<li><x-picto :name="$icon" /><span>{{ $value }}</span></li>@endforeach</ul>
@endif
