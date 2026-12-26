@php($note = \App\Support\Pages::get('produits')->text('health_note'))
@if ($note)<p {{ $attributes->class('note') }}><x-picto name="shield" /><span>{{ $note }}</span></p>@endif
