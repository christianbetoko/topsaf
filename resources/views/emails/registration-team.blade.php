@extends('emails.layout')
@section('preheader', trim($person->prenom . ' ' . $person->nom) . ' s’est inscrit depuis le site.')
@section('reason', 'Avis automatique du site.')
@section('content')
    <x-mail.details :rows="$activity" />
    <x-mail.details :rows="['Prénom' => $person->prenom, 'Nom' => $person->nom, 'Postnom' => $person->postnom, 'Sexe' => $person->sexe, 'Date de naissance' => $person->date_naissance ? \Carbon\Carbon::parse($person->date_naissance)->format('d/m/Y') : null, 'Téléphone' => $person->telephone, 'E-mail' => $person->email, 'Adresse' => $person->adresse, 'Code du parrain' => $person->code_parrain]" />
    <x-mail.button :url="url($person instanceof \App\Models\InscriptionFormation ? '/admin/inscription-formations' : '/admin/inscription-conferences')">Voir les inscriptions</x-mail.button>
@endsection
