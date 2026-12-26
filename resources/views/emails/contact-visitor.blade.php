@extends('emails.layout')
@section('preheader', 'Merci pour votre message. Notre équipe vous répondra par e-mail.')
@section('reason', 'Vous recevez cet e-mail car vous nous avez écrit depuis notre site.')
@section('content')
    <p style="margin:0 0 14px;"> Bonjour {{ $contact->name }},</p>
    <p style="margin:0 0 14px;"> Merci de nous avoir écrit. Notre équipe lit votre message et vous répondra à cette adresse.</p>
    <x-mail.details :rows="['Sujet' => $contact->subject]" />
    <x-mail.quote>{{ $contact->message }}</x-mail.quote>
    <p style="margin:0;">Pour ajouter une précision, répondez simplement à cet e-mail.</p>
@endsection
