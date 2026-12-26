@php
    $mail = e(\App\Support\Emails::inbox());
    $sections = [
        'responsable' => ['Qui utilise vos données', '<p>TOP SANTÉ FUKANG (TOPSAF), à Kinshasa, est responsable des données recueillies sur ce site. Nous appliquons les règles de la République démocratique du Congo, dont le Code du numérique.</p>'],
        'donnees' => ['Les données recueillies', '<ul><li><strong>Contact :</strong> nom, adresse e-mail, objet et message.</li><li><strong>Inscription à une formation ou à une conférence :</strong> prénom, nom, postnom, sexe, adresse, téléphone et e-mail, ainsi que la date de naissance ou le code du parrain si vous les indiquez.</li><li><strong>Newsletter :</strong> adresse e-mail.</li><li><strong>Fréquentation :</strong> nombre de pages vues par jour, sans nom ni adresse.</li></ul><p>N’écrivez pas d’informations médicales sensibles dans les formulaires.</p>'],
        'usage' => ['Pourquoi nous les utilisons', '<p>Pour vous répondre, gérer votre inscription, vous envoyer les nouvelles demandées et protéger le site contre les abus. Nous ne vendons pas vos données.</p>'],
        'acces' => ['Qui y a accès', '<p>Les membres de notre équipe chargés de votre demande, et le webmaster pour l’entretien du site. Le site et ses e-mails sont hébergés par Hostinger.</p>'],
        'duree' => ['Durée de conservation', '<p>Nous gardons vos données le temps de traiter votre demande et d’assurer le suivi des activités. Votre adresse de newsletter est supprimée dès votre désinscription. Vous pouvez demander une suppression à tout moment.</p>'],
        'cookies' => ['Cookies', '<p>Le site utilise seulement des cookies techniques : ils maintiennent la session et sécurisent les formulaires. Il n’y a pas de cookie publicitaire.</p>'],
        'tiers' => ['Services extérieurs', '<p>Certaines pages chargent des polices (Google Fonts), un script d’affichage (jsDelivr) ou des vidéos (YouTube, Vimeo). Ces services reçoivent alors votre adresse IP. Les liens WhatsApp et Google Maps ouvrent des sites qui ont leurs propres règles.</p>'],
        'droits' => ['Vos droits', '<p>Vous pouvez demander à consulter, corriger ou supprimer vos données, ou vous opposer à leur utilisation. Écrivez à <a href="mailto:'.$mail.'">'.$mail.'</a> depuis l’adresse concernée. Chaque newsletter contient aussi un lien de désinscription.</p>'],
        'changements' => ['Changements', '<p>Cette page est mise à jour si nos pratiques changent. La date figure ci-dessous.</p>'],
    ];
@endphp
<x-legal title="Politique de confidentialité" lead="Ce que nous faisons de vos informations, et comment garder la main dessus." updated="26 décembre 2026" :sections="$sections" :brief="['shield' => 'Vos données ne sont pas vendues', 'check' => 'Aucun cookie publicitaire', 'mail' => 'Désinscription en un clic', 'pen' => 'Correction ou suppression sur demande']" />
