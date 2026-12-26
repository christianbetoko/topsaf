@extends('emails.layout')
@section('preheader', $contact->name . ' a écrit depuis le site.')
@section('reason', 'Avis automatique du site.')
@section('content')
    <x-mail.details :rows="['Nom' => $contact->name, 'E-mail' => $contact->email, 'Contact WhatsApp' => $contact->whatsapp, 'Sujet' => $contact->subject]" />
    <x-mail.quote>{{ $contact->message }}</x-mail.quote>
    @if ($contact->email)<p style="margin:0;">Répondre à cet e-mail écrit directement à {{ $contact->name }}.</p>@endif
    @if ($whatsapp = \App\Support\WhatsApp::url($contact->whatsapp, 'Bonjour ' . $contact->name . ', '))<x-mail.button :url="$whatsapp">Répondre sur WhatsApp</x-mail.button>@endif
    <x-mail.button :url="url('/admin/contact-messages')">Ouvrir les messages</x-mail.button>
@endsection
