@extends('emails.layout')
@section('preheader', trim($person->prenom . ' ' . $person->nom) . ' s’est inscrit depuis le site.')
@section('reason', 'Avis automatique du site.')
@section('content')
    <x-mail.details :rows="$activity" />
    <x-mail.details :rows="['Prénom' => $person->prenom, 'Nom' => $person->nom, 'Postnom' => $person->postnom, 'Sexe' => $person->sexe, 'Date de naissance' => $person->date_naissance ? \Carbon\Carbon::parse($person->date_naissance)->format('d/m/Y') : null, 'Contact WhatsApp' => $person->telephone, 'E-mail' => $person->email, 'Adresse' => $person->adresse, 'Parrain' => $person->sponsor(), 'Code parrain' => $person->code_parrain, 'Contact WhatsApp du parrain' => $person->whatsapp_parrain]" />
    @if ($whatsapp = \App\Support\WhatsApp::url($person->telephone, 'Bonjour ' . $person->prenom . ', '))<x-mail.button :url="$whatsapp">Écrire sur WhatsApp</x-mail.button>@endif
    <x-mail.button :url="url($person instanceof \App\Models\InscriptionFormation ? '/admin/inscription-formations' : '/admin/inscription-conferences')">Voir les inscriptions</x-mail.button>
@endsection
