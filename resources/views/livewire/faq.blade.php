@php
    $link = fn ($route, $text) => '<a href="'.route($route).'">'.$text.'</a>';
    $groups = [
        'L’organisation' => [
            'Qu’est-ce que Top Santé Fukang ?' => 'Une organisation créée en 2010 en République démocratique du Congo. Elle réunit la santé naturelle, la formation, l’entrepreneuriat et l’éducation financière. En savoir plus : '.$link('about', 'qui sommes-nous').'.',
            'Quel est le lien avec Fukang ?' => 'Fukang Healthcare est spécialisé dans la médecine naturelle améliorée. Le partenariat a été établi en 2013 pour développer les activités sur le continent africain.',
            'Que veut dire BBS ?' => 'BBS signifie Big Business Show. C’est le nom de nos grandes conférences sur la santé et l’entrepreneuriat.',
            'Où vous trouver ?' => 'Nous avons '.$addressCount.' adresses dans le pays. La page '.$link('nos-adresses', 'Nos adresses').' permet de chercher par ville, commune ou avenue.',
            'Comment devenir membre ?' => 'Contactez l’équipe la plus proche de chez vous. Elle vous expliquera les conditions avant toute décision. '.$link('contact', 'Nous contacter').'.',
        ],
        'Formations et conférences' => [
            'Quels sujets sont abordés ?' => 'La santé physique, la santé financière, les bases de l’entrepreneuriat, le développement personnel et l’organisation autour de ses objectifs.',
            'Comment s’inscrire ?' => 'Ouvrez la page de la '.$link('formations', 'formation').' ou de la '.$link('conferences', 'conférence').', puis choisissez « S’inscrire ». Le formulaire prend quelques minutes.',
            'Que se passe-t-il après l’inscription ?' => 'Vous recevez un e-mail de confirmation. Notre équipe vous contacte ensuite pour la suite. Si rien n’arrive, regardez dans vos courriers indésirables ou écrivez-nous.',
            'Pourquoi mon adresse ou mon numéro est-il refusé ?' => 'Une même adresse e-mail et un même numéro ne peuvent servir qu’une fois. Si vous êtes déjà inscrit, '.$link('contact', 'écrivez-nous').' pour modifier votre inscription.',
        ],
        'Produits' => [
            'Comment acheter un produit ?' => 'Le site présente le '.$link('produits', 'catalogue').', sans paiement en ligne. L’achat se fait auprès de nos équipes, dans l’une de nos '.$link('nos-adresses', 'adresses').'.',
            'Les produits remplacent-ils un traitement médical ?' => 'Non. N’arrêtez jamais un traitement prescrit sans l’accord de votre médecin.',
            'Puis-je les utiliser si je suis enceinte, malade ou sous traitement ?' => 'Demandez d’abord conseil à un médecin ou à un pharmacien, et montrez-lui la composition du produit.',
        ],
        'Vos informations' => [
            'Que faites-vous de mes informations ?' => 'Elles servent à vous répondre et à gérer vos inscriptions. Le détail figure dans la '.$link('confidentialite', 'politique de confidentialité').'.',
            'Comment corriger ou supprimer mes informations ?' => 'Envoyez votre demande depuis la '.$link('contact', 'page Contact').', avec l’adresse e-mail utilisée lors de l’inscription.',
        ],
    ];
@endphp
<div>
    <x-page-head icon="search" title="Questions fréquentes" lead="Les réponses aux questions que l’on nous pose le plus souvent." />
    <section class="section">
        <div class="wrap narrow faq">
            @foreach ($groups as $group => $questions)
                <div class="faq-group">
                    <h2><x-badge-icon :name="['users', 'cap', 'bottle', 'shield'][$loop->index]" />{{ $group }}</h2>
                    @foreach ($questions as $question => $answer)
                        <details @if ($loop->first && $loop->parent->first) open @endif><summary>{{ $question }}</summary><div>{!! $answer !!}</div></details>
                    @endforeach
                </div>
            @endforeach
        </div>
    </section>
    <x-call title="Vous n’avez pas trouvé la réponse ?" />
</div>
