@extends('emails.layout')
@section('preheader', $subscriber->email . ' s’est inscrit à la newsletter.')
@section('reason', 'Avis automatique du site.')
@section('content')
    <x-mail.details :rows="['Adresse' => $subscriber->email, 'Nombre d’abonnés' => \App\Models\NewletterSubscriber::count()]" />
@endsection
