@php
    $mail = e(\App\Support\Emails::inbox());
    $sections = [
        'objet' => ['Objet', '<p>Ces conditions encadrent l’utilisation du site topsante-fukang.com, édité par TOP SANTÉ FUKANG (TOPSAF), association sans but lucratif enregistrée à Kinshasa, en République démocratique du Congo. En utilisant le site, vous les acceptez.</p>'],
        'services' => ['Ce que propose le site', '<p>Le site présente l’organisation, ses formations, ses conférences, ses événements, ses produits et ses adresses. Il permet aussi de nous écrire, de s’inscrire à une activité et de s’abonner à la newsletter.</p><p>Il ne permet pas de payer en ligne.</p>'],
        'sante' => ['Informations de santé', '<p>Les informations sur la santé et sur les produits sont données à titre général. Elles ne constituent ni un diagnostic, ni une ordonnance, ni une promesse de guérison.</p><p>N’interrompez jamais un traitement sans l’accord d’un médecin. En cas d’urgence, rendez-vous dans la structure de santé la plus proche.</p>'],
        'inscriptions' => ['Inscriptions', '<p>Vous vous engagez à donner des informations exactes. L’inscription est une demande : elle est confirmée par notre équipe. Une date, un lieu ou un programme peut changer ; nous prévenons alors les personnes inscrites.</p>'],
        'prix' => ['Produits et prix', '<p>Les prix et les disponibilités sont indicatifs et peuvent évoluer. Seul le prix confirmé par nos équipes au moment de l’achat fait foi.</p>'],
        'usage' => ['Bon usage du site', '<p>Il est interdit de perturber le site, de chercher à accéder à ses parties réservées, d’envoyer des messages abusifs ou d’utiliser l’identité d’une autre personne.</p>'],
        'contenus' => ['Textes, photos et marques', '<p>Les textes, les photos et les logos appartiennent à TOP SANTÉ FUKANG ou à ses partenaires. Toute reprise demande notre accord écrit. Le partage d’un lien vers le site est libre.</p>'],
        'responsabilite' => ['Responsabilité', '<p>Nous veillons à l’exactitude des informations, sans pouvoir garantir l’absence d’erreur ou d’interruption. Les sites vers lesquels nous renvoyons ont leurs propres règles.</p>'],
        'donnees' => ['Données personnelles', '<p>Leur traitement est décrit dans la <a href="'.route('confidentialite').'">politique de confidentialité</a>.</p>'],
        'droit' => ['Droit applicable', '<p>Ces conditions relèvent du droit de la République démocratique du Congo. En cas de désaccord, nous cherchons d’abord une solution à l’amiable.</p>'],
        'webmaster' => ['Webmaster', '<p>Ce site a été conçu et réalisé par <a href="https://christianbetoko.dev" target="_blank" rel="noopener">Christian Betoko</a>, webmaster. Pour un problème technique ou un projet de site, écrivez-lui depuis christianbetoko.dev.</p>'],
        'contact' => ['Contact', '<p>Pour toute question : <a href="mailto:'.$mail.'">'.$mail.'</a>.</p>'],
    ];
@endphp
<x-legal title="Conditions d’utilisation" lead="Les règles à connaître pour utiliser ce site." updated="26 décembre 2026" :sections="$sections" :brief="['eye' => 'Consultation libre et gratuite', 'coins' => 'Aucun paiement en ligne', 'heart' => 'Ne remplace pas un avis médical', 'pen' => 'Informations exactes à l’inscription']" />
