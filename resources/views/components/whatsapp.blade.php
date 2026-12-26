@props(['number' => null, 'message' => 'Bonjour, je souhaite obtenir plus d’informations.', 'look' => 'btn btn-green'])
{{-- Sans numéro : contact général de l'entreprise. Rien n'est affiché s'il n'y en a pas. --}}
@php($url = $number ? \App\Support\WhatsApp::url($number, $message) : \App\Support\WhatsApp::house($message))
@if ($url)<a {{ $attributes->class($look) }} href="{{ $url }}" target="_blank" rel="noopener noreferrer"><i class="fa fa-whatsapp" aria-hidden="true"></i> {{ $slot->isEmpty() ? 'WhatsApp' : $slot }}</a>@endif
