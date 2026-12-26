@extends('emails.layout')
@section('preheader', $contact->name . ' a écrit depuis le site.')
@section('reason', 'Avis automatique du site.')
@section('content')
    <x-mail.details :rows="['Nom' => $contact->name, 'E-mail' => $contact->email, 'Sujet' => $contact->subject]" />
    <x-mail.quote>{{ $contact->message }}</x-mail.quote>
    <p style="margin:0;">Répondre à cet e-mail écrit directement à {{ $contact->name }}.</p>
    <x-mail.button :url="url('/admin/contact-messages')">Ouvrir les messages</x-mail.button>
@endsection
