@extends('emails.layout')
@section('preheader', 'Votre inscription à « ' . $activityTitle . ' » est enregistrée.')
@section('reason', 'Vous recevez cet e-mail car vous vous êtes inscrit depuis notre site.')
@section('content')
    <p style="margin:0 0 14px;">Bonjour {{ $person->prenom }},</p>
    <p style="margin:0 0 14px;">Nous avons bien enregistré votre inscription. Notre équipe vous contactera pour la suite.</p>
    <x-mail.details :rows="$activity" />
    <x-mail.button :url="$activityUrl">Revoir les informations</x-mail.button>
    <p style="margin:14px 0 0;">Pour corriger une information, répondez simplement à cet e-mail.</p>
@endsection
