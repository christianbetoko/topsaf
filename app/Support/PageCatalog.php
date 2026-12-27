<?php

namespace App\Support;

/**
 * Pages d'origine du site : champs modifiables dans l'administration et textes de départ.
 * Un champ : [type, libellé, valeur de départ]. Types : text, area, rich, image, cards, steps, dates, faq, chapters.
 * Une nouvelle clé ajoutée ici apparaît toute seule dans l'administration.
 */
class PageCatalog
{
    /** Textes partagés, sans adresse propre. */
    public const WITHOUT_ADDRESS = ['commun', 'inscription'];

    public const ICONS = [
        'heart' => 'Cœur (santé)', 'leaf' => 'Feuille (nature)', 'cap' => 'Toque (formation)', 'rocket' => 'Fusée (entreprendre)', 'coins' => 'Pièces (finances)',
        'users' => 'Groupe', 'user' => 'Personne', 'pin' => 'Lieu', 'calendar' => 'Calendrier', 'mic' => 'Micro (conférence)', 'phone' => 'Téléphone', 'mail' => 'E-mail',
        'chat' => 'Discussion', 'home' => 'Maison', 'pen' => 'Stylo', 'tag' => 'Étiquette', 'clock' => 'Horloge', 'check' => 'Validé', 'shield' => 'Bouclier', 'photo' => 'Photo',
        'play' => 'Lecture', 'target' => 'Cible', 'eye' => 'Œil', 'handshake' => 'Poignée de main', 'car' => 'Voiture', 'bottle' => 'Flacon', 'search' => 'Loupe', 'globe' => 'Monde', 'gift' => 'Cadeau', 'news' => 'Journal',
    ];

    public const MENUS = ['about' => 'Menu « À propos »', 'activities' => 'Menu « Activités »', 'gallery' => 'Menu « Galerie »'];

    private static ?array $pages = null;

    /** @return array<string, array> Avec « content » : la valeur de départ de chaque champ */
    public static function all(): array
    {
        return self::$pages ??= array_map(function (array $page) {
            $page['content'] = [];
            foreach ($page['fields'] as $fields) {
                foreach ($fields as $name => $field) {
                    $page['content'][$name] = $field[2];
                }
            }

            return $page;
        }, self::pages());
    }

    /** Pages que l'on peut proposer en bas d'une autre. */
    public static function linkable(): array
    {
        return array_map(fn ($page) => $page['title'], array_diff_key(self::all(), array_flip([...self::WITHOUT_ADDRESS, 'home', 'conditions', 'confidentialite'])));
    }

    private static function call(string $title, string $text): array
    {
        return ['Bandeau du bas' => ['call_title' => ['text', 'Titre', $title], 'call_text' => ['area', 'Texte', $text]]];
    }

    private static function item(string $icon, string $title, string $text = '', string $url = ''): array
    {
        return compact('icon', 'title', 'text', 'url');
    }

    private static function pages(): array
    {
        $question = self::call('Une question, une inscription, un produit ?', 'Écrivez-nous ou appelez l’équipe la plus proche de chez vous.');
        $product = self::call('Où se procurer nos produits ?', 'Nos équipes vous renseignent sur la disponibilité et l’utilisation, dans l’adresse la plus proche de chez vous.');

        return [
            'home' => [
                'title' => 'Accueil', 'icon' => 'home', 'image' => 'public-bbs',
                'fields' => [
                    'Première image du slider' => [
                        'hero_title' => ['text', 'Grand titre (le dernier mot est souligné)', 'Prendre soin de soi, apprendre, entreprendre.'],
                        'hero_text' => ['area', 'Texte', 'Médecine naturelle, formation et entrepreneuriat en République démocratique du Congo, depuis 2010.'],
                        'hero_photo' => ['image', 'Photo de la première image du slider', 'foule'],
                    ],
                    'Trois domaines' => [
                        'domains_title' => ['text', 'Titre de la partie', 'Trois façons d’avancer avec nous'],
                        'health_title' => ['text', 'Santé : titre', 'La santé au naturel'],
                        'health_text' => ['area', 'Santé : texte', 'Compléments alimentaires, soins et hygiène de notre partenaire Fukang Healthcare, avec les conseils de nos équipes.'],
                        'training_title' => ['text', 'Formation : titre', 'La formation'],
                        'training_text' => ['area', 'Formation : texte', 'Prendre soin de soi, gérer son argent, lancer une activité et s’organiser autour de ses objectifs.'],
                        'bbs_title' => ['text', 'Conférences : titre', 'Les conférences Business & Santé'],
                        'bbs_text' => ['area', 'Conférences : texte', 'Le Big Business Show réunit nos membres à Kinshasa, à Lubumbashi et ailleurs. Une journée pour apprendre, se rencontrer et saluer les lauréats.'],
                        'bbs_photo' => ['image', 'Conférences : photo', 'public-bbs-large'],
                    ],
                    'Qui nous sommes' => [
                        'story_title' => ['text', 'Titre', 'Une communauté qui apprend et qui entreprend'],
                        'story_text' => ['area', 'Texte', 'Top Santé est née en 2010, à l’initiative de jeunes professionnels de santé et d’opérateurs économiques. Ils voulaient agir sur ce qui freine le plus de familles : la maladie, le manque d’information et le chômage. Aujourd’hui, nos équipes forment, conseillent et réunissent leurs membres dans plusieurs provinces.'],
                        'story_photo' => ['image', 'Grande photo', 'ceremonie'],
                        'story_photo_2' => ['image', 'Petite photo', 'groupe'],
                        'pillars' => ['cards', 'Points forts', [self::item('heart', 'Santé physique'), self::item('coins', 'Santé financière'), self::item('rocket', 'Entrepreneuriat'), self::item('target', 'Développement personnel')]],
                    ],
                    'Conseils santé' => [
                        'tips_title' => ['text', 'Titre', 'Quatre repères simples pour votre santé'],
                        'tips_text' => ['area', 'Texte', 'Ces gestes viennent des recommandations de l’Organisation mondiale de la Santé pour les adultes.'],
                        'tips' => ['cards', 'Éléments', [self::item('leaf', '400 g de fruits et légumes', 'Au moins cinq portions par jour. Le manioc et la patate douce ne comptent pas dans ce total.'), self::item('shield', 'Moins de 5 g de sel', 'Environ une cuillère à café par jour, en comptant les bouillons et les plats préparés.'), self::item('bottle', 'Moins de sucre ajouté', 'Les sucres libres restent sous 10 % de l’énergie de la journée, soit environ 50 g. Les jus en contiennent aussi.'), self::item('clock', '150 minutes d’activité', 'Par semaine, au moins : marcher d’un bon pas, danser ou faire du vélo suffit.')]],
                    ],
                    'Autres titres' => [
                        'news_title' => ['text', 'Actualités', 'Les dernières nouvelles'],
                        'products_title' => ['text', 'Produits', 'Les produits Fukang'],
                        'dates_title' => ['text', 'Parcours', 'Un parcours commencé en 2010'],
                        'quotes_title' => ['text', 'Témoignages', 'Ils ont participé'],
                        'cities_title' => ['text', 'Adresses', '{adresses} adresses à travers la RDC'],
                        'cities_text' => ['text', 'Adresses : texte', 'Une équipe vous accueille près de chez vous.'],
                        'photos_title' => ['text', 'Photos', 'Nos moments forts'],
                    ],
                ] + $question,
            ],
            'about' => [
                'title' => 'Qui sommes-nous', 'lead' => 'Santé, formation et entrepreneuriat en République démocratique du Congo.', 'icon' => 'users', 'image' => 'ceremonie',
                'explore' => ['history', 'formations', 'nos-adresses'],
                'fields' => [
                    'Repères sous le bandeau' => ['points' => ['cards', 'Repères', [self::item('heart', 'Santé physique', 'Les ressources de la médecine naturelle'), self::item('coins', 'Santé financière', 'L’éducation à l’argent'), self::item('rocket', 'Entrepreneuriat', 'Les bases pour se lancer'), self::item('target', 'Développement personnel', 'Des objectifs clairs')]]],
                    'Présentation' => [
                        'intro_photo' => ['image', 'Grande photo', 'laureats'],
                        'intro_photo_2' => ['image', 'Petite photo', 'groupe'],
                        'intro_html' => ['rich', 'Texte ajouté sous la présentation courte', '<p>TOP SANTÉ FUKANG (TOPSAF) est une association sans but lucratif enregistrée à Kinshasa en 2015. Elle travaille là où la santé, la formation et l’emploi se rejoignent : une personne en bonne santé, qui sait gérer son argent et porter un projet, construit plus facilement son autonomie.</p><p>Notre partenaire Fukang Healthcare apporte son savoir-faire en médecine naturelle améliorée. Nos équipes apportent l’écoute, la formation et le suivi, au plus près des quartiers.</p>'],
                        'mission_title' => ['text', 'Titre de la mission', 'Notre mission'],
                        'vision_title' => ['text', 'Titre de la vision', 'Notre vision'],
                        'dates_title' => ['text', 'Titre du parcours', 'Notre parcours'],
                    ],
                    'Ce que nous faisons' => [
                        'work_title' => ['text', 'Titre', 'Ce que nous faisons, concrètement'],
                        'work_text' => ['area', 'Texte', 'Quatre activités qui se complètent, de la prévention au projet.'],
                        'work' => ['cards', 'Éléments', [self::item('heart', 'Sensibiliser à la santé', 'Des échanges sur la prévention, l’hygiène de vie et le bon usage des produits naturels.', '/produits'), self::item('cap', 'Former', 'Des programmes sur la santé, l’argent, l’entreprise et le développement personnel.', '/formations'), self::item('mic', 'Rassembler', 'De grandes conférences Business & Santé, suivies de la remise des prix.', '/conferences'), self::item('handshake', 'Accompagner', 'Des équipes présentes dans {adresses} adresses pour répondre et orienter.', '/nos-adresses')]],
                    ],
                    'Nos valeurs' => [
                        'values_title' => ['text', 'Titre', 'Ce qui guide nos équipes'],
                        'values_text' => ['area', 'Texte', null],
                        'values' => ['cards', 'Éléments', [self::item('cap', 'Apprendre toujours', 'Chacun peut progresser, quel que soit son point de départ.'), self::item('users', 'Avancer ensemble', 'Les plus expérimentés accompagnent les nouveaux.'), self::item('check', 'Être responsable', 'Des choix éclairés, pour sa santé comme pour son argent.'), self::item('eye', 'Saisir les occasions', 'Regarder autour de soi et transformer une idée en projet.')]],
                    ],
                ] + self::call('Venez nous rencontrer', 'Écrivez-nous ou appelez l’équipe la plus proche de chez vous.'),
            ],
            'history' => [
                'title' => 'Notre histoire', 'lead' => 'Les grandes étapes, de 2010 à aujourd’hui.', 'icon' => 'clock', 'image' => 'foule',
                'explore' => ['about', 'photos', 'evenements'],
                'fields' => [
                    'Les dates' => ['dates' => ['dates', 'Étapes (aussi montrées sur l’accueil et « Qui sommes-nous »)', [self::item('heart', '2010', 'Création de Top Santé en RDC'), self::item('handshake', '2013', 'Partenariat avec Fukang'), self::item('shield', '2015', 'Association enregistrée à Kinshasa'), self::item('pin', '{annee}', '{adresses} adresses dans le pays')]]],
                    'Récit' => [
                        'story_title' => ['text', 'Titre du récit', 'D’une idée à une communauté'],
                        'story_photo' => ['image', 'Photo', 'remise'],
                        'story_photo_2' => ['image', 'Petite photo', 'salle'],
                        'story_html' => ['rich', 'Texte court', '<p>En 2010, de jeunes professionnels de santé et des opérateurs économiques créent Top Santé en République démocratique du Congo. Leur constat est simple : la maladie, la pauvreté, le manque d’information et le chômage se nourrissent les uns les autres. Il faut donc agir sur tous à la fois.</p><p>En 2013, le partenariat avec Fukang ouvre la voie à la médecine naturelle améliorée et à de nouveaux marchés africains. En 2015, l’association est enregistrée à Kinshasa.</p><p>Les activités s’élargissent ensuite à l’entrepreneuriat et à l’éducation financière. Les conférences Business & Santé deviennent le grand rendez-vous de la communauté : en mai 2026, la troisième édition se tient à l’Échangeur de Limete, à Kinshasa.</p>'],
                        'photos_title' => ['text', 'Titre des photos', 'En images'],
                    ],
                    'Ce qui n’a pas changé' => [
                        'drivers_title' => ['text', 'Titre', 'Ce qui n’a pas changé depuis 2010'],
                        'drivers_text' => ['area', 'Texte', 'Les activités ont grandi, l’ambition est restée la même.'],
                        'drivers' => ['cards', 'Éléments', [self::item('users', 'Renforcer les personnes', 'Donner des connaissances utiles tous les jours.'), self::item('rocket', 'Encourager l’autonomie', 'Aider chacun à porter son propre projet.'), self::item('globe', 'Ouvrir des possibilités', 'Créer un cadre favorable, en RDC et ailleurs en Afrique.')]],
                    ],
                ] + self::call('Écrivez la suite avec nous', 'Écrivez-nous ou appelez l’équipe la plus proche de chez vous.'),
            ],
            'nos-adresses' => [
                'title' => 'Nos adresses', 'lead' => '{adresses} lieux d’accueil en République démocratique du Congo.', 'icon' => 'pin', 'image' => 'groupe',
                'explore' => ['formations', 'produits', 'contact'],
                'fields' => [
                    'Repères sous le bandeau' => ['points' => ['cards', 'Repères', [self::item('search', 'Cherchez', 'Votre ville, votre commune ou votre avenue'), self::item('pin', 'Repérez', 'Un lien ouvre l’itinéraire'), self::item('phone', 'Écrivez avant de venir', 'Une équipe vous répond', '/contact')]]],
                    'Sur place' => [
                        'visit_title' => ['text', 'Titre', 'Que trouverez-vous sur place ?'],
                        'visit_text' => ['area', 'Texte', 'Nos équipes vous reçoivent et vous orientent.'],
                        'visit' => ['cards', 'Éléments', [self::item('chat', 'Une écoute', 'Expliquez votre besoin : une formation, un produit ou une simple question.'), self::item('bottle', 'Les produits', 'Renseignez-vous sur les produits, leur usage et leur disponibilité.'), self::item('cap', 'Les programmes', 'Demandez les prochaines dates de formation et de conférence.'), self::item('users', 'L’adhésion', 'L’équipe vous explique les conditions avant toute décision.')]],
                    ],
                ] + self::call('Pas d’adresse près de chez vous ?', 'Écrivez-nous : nous vous mettrons en relation avec l’équipe la plus proche.'),
            ],
            'testimolnials' => [
                'title' => 'Témoignages', 'lead' => 'Les retours de celles et ceux qui ont participé à nos activités.', 'icon' => 'chat', 'image' => 'laureats',
                'explore' => ['formations', 'conferences', 'videos'],
                'fields' => [
                    'La page' => ['list_title' => ['text', 'Titre de la liste', 'Ils racontent leur expérience'], 'list_text' => ['area', 'Texte', 'Chaque parcours est personnel. Ces témoignages partagent une expérience ; ils ne remplacent pas un avis médical et ne promettent pas de résultat.']],
                    'Partager son expérience' => [
                        'share_title' => ['text', 'Titre', 'Et vous, que retenez-vous ?'],
                        'share_text' => ['area', 'Texte', 'Votre retour aide d’autres personnes à se décider.'],
                        'share' => ['cards', 'Éléments', [self::item('pen', 'Racontez', 'Quelle activité avez-vous suivie, et qu’en avez-vous fait ensuite ?', '/contact'), self::item('photo', 'Illustrez', 'Une photo ou une vidéo rend votre histoire plus vivante.'), self::item('shield', 'Gardez la main', 'Précisez si vous acceptez que votre nom et votre photo soient publiés.')]],
                    ],
                ] + $question,
            ],
            'faq' => [
                'title' => 'Questions fréquentes', 'lead' => 'Les réponses aux questions que l’on nous pose le plus souvent.', 'icon' => 'search', 'image' => 'participants',
                'explore' => ['about', 'formations', 'produits'],
                'fields' => ['Les questions' => ['groups' => ['faq', 'Thèmes', self::FAQ]]] + self::call('Vous n’avez pas trouvé la réponse ?', 'Écrivez-nous ou appelez l’équipe la plus proche de chez vous.'),
            ],
            'formations' => [
                'title' => 'Formations', 'lead' => 'Choisissez votre programme et inscrivez-vous en ligne.', 'icon' => 'cap', 'image' => 'remise',
                'explore' => ['conferences', 'testimolnials', 'nos-adresses'],
                'fields' => [
                    'Repères sous le bandeau' => ['points' => ['cards', 'Repères', [self::item('heart', 'Santé physique'), self::item('coins', 'Santé financière'), self::item('rocket', 'Entrepreneuriat'), self::item('target', 'Développement personnel')]]],
                    'La liste' => ['list_title' => ['text', 'Titre', 'Les programmes ouverts']],
                    'Les thèmes' => [
                        'themes_title' => ['text', 'Titre', 'Ce que vous allez apprendre'],
                        'themes_text' => ['area', 'Texte', 'Nos programmes partent de la vie de tous les jours et avancent pas à pas.'],
                        'themes' => ['cards', 'Éléments', [self::item('heart', 'Santé physique', 'Alimentation, activité, sommeil, prévention : des habitudes simples à garder dans la durée.'), self::item('coins', 'Santé financière', 'Tenir un budget, épargner régulièrement, distinguer une dépense d’un investissement.'), self::item('rocket', 'Bases de l’entrepreneuriat', 'Trouver une idée, connaître ses clients, fixer un prix et suivre ses comptes.'), self::item('target', 'Développement personnel', 'Prendre la parole, gagner en confiance, travailler en équipe.'), self::item('calendar', 'Organisation', 'Fixer un objectif, le découper en étapes et tenir ses délais.')]],
                    ],
                    'Pourquoi se former' => [
                        'why_title' => ['text', 'Titre', 'Pourquoi l’éducation financière compte'],
                        'why_html' => ['rich', 'Texte', '<p>En RDC, la Stratégie nationale d’inclusion financière vise un taux d’inclusion financière de 65 % en 2028, contre 38,5 % en 2022. L’éducation financière en est l’un des piliers.</p><p>Savoir compter, comparer et prévoir protège une famille. C’est aussi ce qui permet à une petite activité de durer. Nos formations abordent ces sujets avec des mots simples et des exemples du quotidien.</p>'],
                        'why_photo' => ['image', 'Grande photo', 'groupe'],
                        'why_photo_2' => ['image', 'Petite photo', 'laureats'],
                    ],
                    'Comment s’inscrire' => [
                        'steps_title' => ['text', 'Titre', 'S’inscrire en trois étapes'],
                        'steps' => ['steps', 'Étapes', [self::item('cap', 'Choisissez un programme', 'Dates, lieu et prix figurent sur sa page.'), self::item('pen', 'Remplissez le formulaire', 'Il prend quelques minutes.'), self::item('phone', 'Nous vous contactons', 'Un e-mail confirme votre demande, puis l’équipe vous appelle.')]],
                        'steps_photo' => ['image', 'Photo', 'laureats'],
                    ],
                    'Page d’une formation' => ['detail_title' => ['text', 'Titre du texte', 'À propos de cette formation'], 'video_title' => ['text', 'Titre de la vidéo', 'La formation en vidéo']],
                ] + $question,
            ],
            'conferences' => [
                'title' => 'Conférences et BBS', 'lead' => 'Les prochaines dates du Big Business Show.', 'icon' => 'mic', 'image' => 'public-bbs-large',
                'explore' => ['evenements', 'formations', 'videos'],
                'fields' => [
                    'Repères sous le bandeau' => ['points' => ['cards', 'Repères', [self::item('heart', 'Santé', 'Mieux connaître la médecine naturelle'), self::item('rocket', 'Entrepreneuriat', 'Des parcours et des idées'), self::item('gift', 'Remise de prix', 'Les lauréats à l’honneur')]]],
                    'La liste' => ['list_title' => ['text', 'Titre', 'Les prochaines dates']],
                    'Présentation du BBS' => [
                        'about_title' => ['text', 'Titre', 'Le Big Business Show, c’est quoi ?'],
                        'about_html' => ['rich', 'Texte', '<p>BBS est le nom de nos grandes conférences sur la santé et l’entrepreneuriat. Elles réunissent nos membres à Kinshasa, à Lubumbashi et ailleurs, et se terminent par la remise des prix.</p><p>En août 2025, Lubumbashi a accueilli une grande conférence suivie d’une cérémonie de remise des prix. En mai 2026, la communauté s’est retrouvée à l’Échangeur de Limete, à Kinshasa, pour la troisième conférence Business & Santé.</p>'],
                        'about_photo' => ['image', 'Grande photo', 'participants'],
                        'about_photo_2' => ['image', 'Petite photo', 'remise'],
                        'albums_title' => ['text', 'Titre des albums', 'Les rencontres en images'],
                    ],
                    'Une journée au BBS' => [
                        'day_title' => ['text', 'Titre', 'À quoi ressemble une journée BBS ?'],
                        'day_text' => ['area', 'Texte', null],
                        'day' => ['cards', 'Éléments', [self::item('mic', 'Écouter', 'Des intervenants partagent leur expérience de la santé et de l’entreprise.'), self::item('chat', 'Échanger', 'Des membres venus de plusieurs villes se rencontrent et comparent leurs idées.'), self::item('gift', 'Célébrer', 'Les prix spéciaux récompensent l’engagement des lauréats.')]],
                    ],
                    'Page d’une conférence' => ['detail_title' => ['text', 'Titre du texte', 'À propos de cette rencontre'], 'video_title' => ['text', 'Titre de la vidéo', 'La conférence en vidéo']],
                ] + $question,
            ],
            'evenements' => [
                'title' => 'Événements', 'lead' => 'Revivez en images les rencontres partagées avec notre communauté.', 'icon' => 'calendar', 'image' => 'participants',
                'explore' => ['photos', 'videos', 'conferences'],
                'fields' => [
                    'La page' => ['list_title' => ['text', 'Titre de la liste', 'Les rencontres passées'], 'list_text' => ['area', 'Texte', 'Conférences, remises de prix, accueil de nouveaux membres : chaque rencontre laisse des images et des souvenirs. Ouvrez un événement pour voir ses photos et ses vidéos.'], 'albums_title' => ['text', 'Titre des albums', 'Tous nos albums']],
                    'Page d’un événement' => ['detail_title' => ['text', 'Titre du texte', 'À propos de cet événement'], 'photos_title' => ['text', 'Titre des photos', 'L’événement en images'], 'video_title' => ['text', 'Titre de la vidéo', 'L’événement en vidéo']],
                ] + $question,
            ],
            'actualites' => [
                'title' => 'Actualités', 'lead' => 'Les nouvelles de TOP SANTÉ FUKANG et de ses équipes.', 'icon' => 'news', 'image' => 'assemblee',
                'explore' => ['evenements', 'conferences', 'photos'],
                'fields' => [
                    'La page' => ['list_title' => ['text', 'Titre de la liste', 'Quoi de neuf ?'], 'list_text' => ['area', 'Texte', 'Annonces, retours d’événements et conseils santé, publiés par notre équipe.']],
                    'Page d’une actualité' => ['photos_title' => ['text', 'Titre des photos', 'En images'], 'related_title' => ['text', 'Titre des autres actualités', 'À lire aussi']],
                ] + $question,
            ],
            'photos' => [
                'title' => 'Albums photos', 'lead' => 'Nos rencontres et nos étapes, album par album.', 'icon' => 'photo', 'image' => 'ceremonie',
                'explore' => ['videos', 'evenements', 'history'],
                'fields' => ['La page' => ['list_title' => ['text', 'Titre de la liste', 'Choisissez un album'], 'list_text' => ['area', 'Texte', 'Les visages, les scènes et les cérémonies qui racontent notre communauté. Vous étiez présent ? Cherchez-vous dans la foule, puis partagez l’album.']]] + $question,
            ],
            'videos' => [
                'title' => 'Galerie vidéos', 'lead' => 'Conférences, événements et témoignages à regarder ici.', 'icon' => 'play', 'image' => 'salle',
                'explore' => ['photos', 'evenements', 'testimolnials'],
                'fields' => ['La page' => ['list_title' => ['text', 'Titre de la liste', 'À regarder maintenant'], 'list_text' => ['area', 'Texte', 'Revoyez les interventions, l’ambiance des salles et les paroles de participants. La vidéo se lit ici, sans quitter le site.']]] + $question,
            ],
            'produits' => [
                'title' => 'Nos produits', 'lead' => 'Compléments alimentaires, soins et hygiène de la gamme Fukang.', 'icon' => 'bottle', 'image' => 'consultation',
                'explore' => ['nos-adresses', 'faq', 'formations'],
                'fields' => [
                    'Repères sous le bandeau' => ['points' => ['cards', 'Repères', [self::item('leaf', 'Gamme naturelle', 'Conçue par Fukang Healthcare'), self::item('pin', '{adresses} adresses', 'Pour voir et acheter', '/nos-adresses'), self::item('chat', 'Un conseil', 'Nos équipes vous répondent', '/contact')]]],
                    'La liste' => ['list_title' => ['text', 'Titre', 'Le catalogue']],
                    'Bien choisir' => [
                        'guide_title' => ['text', 'Titre', 'Bien choisir et bien utiliser'],
                        'guide_text' => ['area', 'Texte', 'Un produit naturel reste un produit actif. Quelques réflexes évitent les erreurs.'],
                        'guide' => ['cards', 'Éléments', [self::item('search', 'Lire l’étiquette', 'Composition, dose, date de péremption et mode de conservation.'), self::item('chat', 'Parler à un soignant', 'Surtout pendant une grossesse, avec une maladie chronique ou un traitement en cours.'), self::item('clock', 'Respecter la dose', 'Prendre plus ne donne pas de meilleurs résultats et peut être risqué.'), self::item('shield', 'Garder son traitement', 'Ne remplacez jamais un médicament prescrit sans l’accord du médecin.')]],
                    ],
                    'La médecine naturelle' => [
                        'natural_title' => ['text', 'Titre', 'La médecine traditionnelle, une pratique bien vivante'],
                        'natural_html' => ['rich', 'Texte', '<p>Selon le <a href="https://www.afro.who.int/fr/regional-director/speeches-messages/journee-de-la-medecine-traditionnelle-2023">Bureau régional de l’OMS pour l’Afrique</a>, environ 80 % de la population de la région se tourne vers la médecine traditionnelle.</p><p>L’OMS a adopté une stratégie mondiale pour 2025-2034. Elle demande davantage de preuves scientifiques, des produits sûrs et un cadre clair, pour que cette médecine complète les soins sans s’y opposer. C’est dans cet esprit que nous vous invitons à demander conseil avant d’utiliser un produit.</p>'],
                        'natural_photo' => ['image', 'Grande photo', 'consultation'],
                        'natural_photo_2' => ['image', 'Petite photo', 'groupe'],
                    ],
                    'Comment acheter' => [
                        'steps_title' => ['text', 'Titre', 'Comment acheter ?'],
                        'steps' => ['steps', 'Étapes', [self::item('bottle', 'Repérez un produit', 'Lisez sa composition et son usage.'), self::item('chat', 'Posez vos questions', 'Prix, disponibilité et utilisation.'), self::item('pin', 'Passez à l’adresse la plus proche', 'L’achat se fait auprès de nos équipes, jamais en ligne.')]],
                        'steps_photo' => ['image', 'Photo', 'participants'],
                        'health_note' => ['area', 'Avertissement santé', 'Ces produits ne remplacent ni un avis médical ni un traitement prescrit. En cas de maladie, de grossesse ou de traitement en cours, demandez conseil à un médecin.'],
                    ],
                    'Page d’un produit' => ['related_title' => ['text', 'Titre des autres produits', 'Dans la même gamme']],
                ] + $product,
            ],
            'contact' => [
                'title' => 'Contact', 'lead' => 'Appelez, écrivez sur WhatsApp ou envoyez un message.', 'icon' => 'chat', 'image' => 'groupe',
                'explore' => ['nos-adresses', 'faq', 'formations'],
                'fields' => [
                    'Repères sous le bandeau' => ['points' => ['cards', 'Repères', [self::item('phone', 'Sur WhatsApp', 'Le numéro est plus bas', '#equipes'), self::item('mail', 'Par écrit', 'Réponse par e-mail ou WhatsApp', '#message'), self::item('pin', 'Sur place', '{adresses} adresses dans le pays', '/nos-adresses')]]],
                    'Le formulaire' => ['form_title' => ['text', 'Titre', 'Envoyer un message'], 'form_text' => ['text', 'Texte', 'Nous vous répondrons par e-mail.'], 'teams_title' => ['text', 'Titre des numéros', 'Nos équipes']],
                    'Avant d’écrire' => [
                        'prepare_title' => ['text', 'Titre', 'Pour une réponse plus rapide'],
                        'prepare_text' => ['area', 'Texte', 'Quelques détails nous aident à vous orienter dès le premier message.'],
                        'prepare' => ['cards', 'Éléments', [self::item('pin', 'Votre ville', 'Nous vous indiquons l’équipe la plus proche.'), self::item('tag', 'Votre sujet', 'Le nom de la formation, de la conférence ou du produit.'), self::item('phone', 'Un numéro joignable', 'Utile si vous préférez être rappelé.'), self::item('shield', 'Pas de détails médicaux', 'Parlez-en plutôt avec un soignant : un e-mail n’est pas fait pour cela.')]],
                    ],
                ],
            ],
            'inscription' => [
                'title' => 'Formulaires d’inscription', 'icon' => 'pen', 'image' => 'remise',
                'fields' => ['Après l’envoi' => ['steps' => ['steps', 'Étapes montrées à côté du formulaire', [self::item('pen', 'Vous remplissez ce formulaire'), self::item('mail', 'Un e-mail confirme votre inscription'), self::item('phone', 'Notre équipe vous contacte')]]]],
            ],
            'conditions' => [
                'title' => 'Conditions d’utilisation', 'lead' => 'Les règles à connaître pour utiliser ce site.', 'icon' => 'shield', 'image' => 'assemblee',
                'fields' => [
                    'Repères sous le bandeau' => ['points' => ['cards', 'Repères', [self::item('eye', 'Consultation libre et gratuite'), self::item('coins', 'Aucun paiement en ligne'), self::item('heart', 'Ne remplace pas un avis médical'), self::item('pen', 'Informations exactes à l’inscription')]]],
                    'Le texte' => ['chapters' => ['chapters', 'Articles', self::TERMS], 'updated' => ['text', 'Dernière mise à jour', '26 décembre 2026']],
                ],
            ],
            'confidentialite' => [
                'title' => 'Politique de confidentialité', 'lead' => 'Ce que nous faisons de vos informations, et comment garder la main dessus.', 'icon' => 'shield', 'image' => 'assemblee',
                'fields' => [
                    'Repères sous le bandeau' => ['points' => ['cards', 'Repères', [self::item('shield', 'Vos données ne sont pas vendues'), self::item('check', 'Aucun cookie publicitaire'), self::item('mail', 'Désinscription en un clic'), self::item('pen', 'Correction ou suppression sur demande')]]],
                    'Le texte' => ['chapters' => ['chapters', 'Articles', self::PRIVACY], 'updated' => ['text', 'Dernière mise à jour', '26 décembre 2026']],
                ],
            ],
            'commun' => [
                'title' => 'Textes communs à toutes les pages', 'icon' => 'globe', 'image' => 'salle',
                'fields' => [
                    'Newsletter' => ['news_title' => ['text', 'Titre', 'Restez informé'], 'news_text' => ['text', 'Texte', 'Formations, conférences et nouveautés par e-mail.']],
                    'Pied de page' => ['footer_text' => ['area', 'Présentation sous les logos', 'Santé, formation et entrepreneuriat en République démocratique du Congo, depuis 2010.']],
                    'Suggestions en bas de page' => ['explore_title' => ['text', 'Titre', 'À découvrir aussi']],
                ],
            ],
        ];
    }

    private const FAQ = [
        ['icon' => 'users', 'title' => 'L’organisation', 'items' => [
            ['title' => 'Qu’est-ce que Top Santé Fukang ?', 'html' => '<p>Une organisation créée en 2010 en République démocratique du Congo. Elle réunit la santé naturelle, la formation, l’entrepreneuriat et l’éducation financière. En savoir plus : <a href="/apropos">qui sommes-nous</a>.</p>'],
            ['title' => 'Quel est le lien avec Fukang ?', 'html' => '<p>Fukang Healthcare est spécialisé dans la médecine naturelle améliorée. Le partenariat a été établi en 2013 pour développer les activités sur le continent africain.</p>'],
            ['title' => 'Que veut dire BBS ?', 'html' => '<p>BBS signifie Big Business Show. C’est le nom de nos grandes conférences sur la santé et l’entrepreneuriat.</p>'],
            ['title' => 'Où vous trouver ?', 'html' => '<p>Nous avons {adresses} adresses dans le pays. La page <a href="/nos-adresses">Nos adresses</a> permet de chercher par ville, commune ou avenue.</p>'],
            ['title' => 'Comment devenir membre ?', 'html' => '<p>Contactez l’équipe la plus proche de chez vous. Elle vous expliquera les conditions avant toute décision. <a href="/contact">Nous contacter</a>.</p>'],
        ]],
        ['icon' => 'cap', 'title' => 'Formations et conférences', 'items' => [
            ['title' => 'Pourquoi parler de santé financière ?', 'html' => '<p>Un budget tenu et une petite épargne aident à faire face aux imprévus, y compris aux frais de santé. C’est aussi la base de tout projet d’entreprise.</p>'],
            ['title' => 'Comment se déroule une conférence Business & Santé ?', 'html' => '<p>Des intervenants parlent de santé et d’entrepreneuriat, les participants échangent, puis des prix sont remis aux lauréats. Le lieu et la date figurent sur la page de chaque <a href="/conferences">conférence</a>.</p>'],
            ['title' => 'Quels sujets sont abordés ?', 'html' => '<p>La santé physique, la santé financière, les bases de l’entrepreneuriat, le développement personnel et l’organisation autour de ses objectifs.</p>'],
            ['title' => 'Comment s’inscrire ?', 'html' => '<p>Ouvrez la page de la <a href="/formations">formation</a> ou de la <a href="/conferences">conférence</a>, puis choisissez « S’inscrire ». Le formulaire prend quelques minutes.</p>'],
            ['title' => 'Que se passe-t-il après l’inscription ?', 'html' => '<p>Notre équipe vous contacte sur WhatsApp pour la suite. Si vous avez indiqué un e-mail, vous recevez aussi une confirmation : regardez dans vos courriers indésirables si elle n’arrive pas.</p>'],
            ['title' => 'Pourquoi mon adresse ou mon numéro est-il refusé ?', 'html' => '<p>Une même adresse e-mail et un même numéro ne peuvent servir qu’une fois. Si vous êtes déjà inscrit, <a href="/contact">écrivez-nous</a> pour modifier votre inscription.</p>'],
        ]],
        ['icon' => 'bottle', 'title' => 'Produits', 'items' => [
            ['title' => 'Qu’est-ce qu’un complément alimentaire ?', 'html' => '<p>Un produit qui complète l’alimentation, par exemple avec des vitamines, des minéraux ou des plantes. Il ne remplace ni un repas équilibré ni un médicament.</p>'],
            ['title' => 'Comment acheter un produit ?', 'html' => '<p>Le site présente le <a href="/produits">catalogue</a>, sans paiement en ligne. L’achat se fait auprès de nos équipes, dans l’une de nos <a href="/nos-adresses">adresses</a>.</p>'],
            ['title' => 'Les produits remplacent-ils un traitement médical ?', 'html' => '<p>Non. N’arrêtez jamais un traitement prescrit sans l’accord de votre médecin.</p>'],
            ['title' => 'Puis-je les utiliser si je suis enceinte, malade ou sous traitement ?', 'html' => '<p>Demandez d’abord conseil à un médecin ou à un pharmacien, et montrez-lui la composition du produit.</p>'],
        ]],
        ['icon' => 'shield', 'title' => 'Vos informations', 'items' => [
            ['title' => 'Que faites-vous de mes informations ?', 'html' => '<p>Elles servent à vous répondre et à gérer vos inscriptions. Le détail figure dans la <a href="/politique-confidentialite">politique de confidentialité</a>.</p>'],
            ['title' => 'Comment corriger ou supprimer mes informations ?', 'html' => '<p>Envoyez votre demande depuis la <a href="/contact">page Contact</a>, avec l’adresse e-mail utilisée lors de l’inscription.</p>'],
        ]],
    ];

    private const TERMS = [
        ['title' => 'Objet', 'html' => '<p>Ces conditions encadrent l’utilisation du site topsante-fukang.com, édité par TOP SANTÉ FUKANG (TOPSAF), association sans but lucratif enregistrée à Kinshasa, en République démocratique du Congo. En utilisant le site, vous les acceptez.</p>'],
        ['title' => 'Ce que propose le site', 'html' => '<p>Le site présente l’organisation, ses formations, ses conférences, ses événements, ses produits et ses adresses. Il permet aussi de nous écrire, de s’inscrire à une activité et de s’abonner à la newsletter.</p><p>Il ne permet pas de payer en ligne.</p>'],
        ['title' => 'Informations de santé', 'html' => '<p>Les informations sur la santé et sur les produits sont données à titre général. Elles ne constituent ni un diagnostic, ni une ordonnance, ni une promesse de guérison.</p><p>N’interrompez jamais un traitement sans l’accord d’un médecin. En cas d’urgence, rendez-vous dans la structure de santé la plus proche.</p>'],
        ['title' => 'Inscriptions', 'html' => '<p>Vous vous engagez à donner des informations exactes. L’inscription est une demande : elle est confirmée par notre équipe. Une date, un lieu ou un programme peut changer ; nous prévenons alors les personnes inscrites.</p>'],
        ['title' => 'Produits et prix', 'html' => '<p>Les prix et les disponibilités sont indicatifs et peuvent évoluer. Seul le prix confirmé par nos équipes au moment de l’achat fait foi.</p>'],
        ['title' => 'Bon usage du site', 'html' => '<p>Il est interdit de perturber le site, de chercher à accéder à ses parties réservées, d’envoyer des messages abusifs ou d’utiliser l’identité d’une autre personne.</p>'],
        ['title' => 'Textes, photos et marques', 'html' => '<p>Les textes, les photos et les logos appartiennent à TOP SANTÉ FUKANG ou à ses partenaires. Toute reprise demande notre accord écrit. Le partage d’un lien vers le site est libre.</p>'],
        ['title' => 'Responsabilité', 'html' => '<p>Nous veillons à l’exactitude des informations, sans pouvoir garantir l’absence d’erreur ou d’interruption. Les sites vers lesquels nous renvoyons ont leurs propres règles.</p>'],
        ['title' => 'Données personnelles', 'html' => '<p>Leur traitement est décrit dans la <a href="/politique-confidentialite">politique de confidentialité</a>.</p>'],
        ['title' => 'Droit applicable', 'html' => '<p>Ces conditions relèvent du droit de la République démocratique du Congo. En cas de désaccord, nous cherchons d’abord une solution à l’amiable.</p>'],
        ['title' => 'Webmaster', 'html' => '<p>Ce site a été conçu et réalisé par <a href="https://christianbetoko.dev" target="_blank" rel="noopener">Christian Betoko</a>, webmaster. Pour un problème technique ou un projet de site, écrivez-lui depuis christianbetoko.dev.</p>'],
        ['title' => 'Contact', 'html' => '<p>Pour toute question : <a href="mailto:{email}">{email}</a>.</p>'],
    ];

    private const PRIVACY = [
        ['title' => 'Qui utilise vos données', 'html' => '<p>TOP SANTÉ FUKANG (TOPSAF), à Kinshasa, est responsable des données recueillies sur ce site. Nous appliquons les règles de la République démocratique du Congo, dont le Code du numérique.</p>'],
        ['title' => 'Les données recueillies', 'html' => '<ul><li><strong>Contact :</strong> nom, contact WhatsApp ou adresse e-mail, objet et message.</li><li><strong>Inscription à une formation ou à une conférence :</strong> prénom, nom, postnom, sexe, adresse et contact WhatsApp, ainsi que l’e-mail, la date de naissance et les informations sur votre parrain (nom, code, contact WhatsApp) si vous les indiquez.</li><li><strong>Newsletter :</strong> adresse e-mail.</li><li><strong>Fréquentation :</strong> nombre de pages vues et de visiteurs par jour. Pour ne pas compter deux fois une personne, une empreinte anonyme de la connexion est gardée un jour, puis effacée.</li></ul><p>N’écrivez pas d’informations médicales sensibles dans les formulaires.</p>'],
        ['title' => 'Pourquoi nous les utilisons', 'html' => '<p>Pour vous répondre, gérer votre inscription, vous envoyer les nouvelles demandées et protéger le site contre les abus. Nous ne vendons pas vos données.</p>'],
        ['title' => 'Qui y a accès', 'html' => '<p>Les membres de notre équipe chargés de votre demande, et le webmaster pour l’entretien du site. Le site et ses e-mails sont hébergés par Hostinger.</p>'],
        ['title' => 'Durée de conservation', 'html' => '<p>Nous gardons vos données le temps de traiter votre demande et d’assurer le suivi des activités. Votre adresse de newsletter est supprimée dès votre désinscription. Vous pouvez demander une suppression à tout moment.</p>'],
        ['title' => 'Cookies', 'html' => '<p>Le site utilise seulement des cookies techniques : ils maintiennent la session et sécurisent les formulaires. Il n’y a pas de cookie publicitaire.</p>'],
        ['title' => 'Services extérieurs', 'html' => '<p>Certaines pages chargent des polices (Google Fonts), un script d’affichage (jsDelivr) ou des vidéos (YouTube, Vimeo). Ces services reçoivent alors votre adresse IP. Les liens WhatsApp et Google Maps ouvrent des sites qui ont leurs propres règles.</p>'],
        ['title' => 'Vos droits', 'html' => '<p>Vous pouvez demander à consulter, corriger ou supprimer vos données, ou vous opposer à leur utilisation. Écrivez à <a href="mailto:{email}">{email}</a> depuis l’adresse concernée. Chaque newsletter contient aussi un lien de désinscription.</p>'],
        ['title' => 'Changements', 'html' => '<p>Cette page est mise à jour si nos pratiques changent. La date figure ci-dessous.</p>'],
    ];
}
