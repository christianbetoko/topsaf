@props(['page'])
{{-- Fin commune : sections ajoutées dans l'administration, suggestions, bandeau de contact --}}
<x-blocks :page="$page" place="after" />
<x-explore :page="$page" />
@if ($page->text('call_title'))<x-call :title="$page->text('call_title')" :text="$page->text('call_text')" />@endif
