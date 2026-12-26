@extends('emails.layout')
@section('preheader', 'Votre inscription à la newsletter est enregistrée.')
@section('reason', 'Vous recevez cet e-mail car cette adresse a été inscrite à notre newsletter. Si ce n’était pas vous, désinscrivez-la ici.')
@section('content')
    <p style="margin:0 0 14px;">Bonjour,</p>
    <p style="margin:0 0 14px;">Merci pour votre inscription. Vous recevrez ici nos prochaines formations, conférences et nouveautés.</p>
    <x-mail.button :url="route('conferences')">Voir les prochaines rencontres</x-mail.button>
@endsection
