<?php
// Voir _modele.php pour l'explication de chaque champ.

return [
    'titre'  => 'Party on the Deathfloor',
    'ordre'  => 4,
    'resume' => 'Jeu réalisé pendant une game jam sur le thème des clicks',

    'type'          => 'Événement',   // 'academique', 'personnel', 'professionnel' ou 'evenement'
    'cadre'         => 'Code Game jam 2026',   // nom de la jam (ex. Game Jam IUT 2025)
    'statut'        => 'Terminé',
    'periode'       => '2026',
    'duree'         => '36 heures',     // ex. 48 h
    'taille_equipe' => '8 personnes',
    'technos'       => ['Godot', 'Git'],

    'vignette' => 'images/projets/party_on_the_deathfloor/vignette.png',
    'liens'    => [
        ['texte' => 'Jouer sur itch.io', 'url' => 'https://artieur262n2.itch.io/party-on-the-deathfloor'],
    ],

    'contexte'  => <<<'HTML'
    <p> 
        Thème imposé étaint "fête des clicks", on est donc parti sur un jeu uniquement à la souris où on devait cliquer sur des personnages supect dans une boite de nuit.',   // thème imposé, contraintes, durée de la jam...
    </p>
    HTML,
    'methodes'  => <<<'HTML'
        <p>
            Nous avons utilisé une division du travail où j\'étais le chef de projet et j\'ai donc organisé le travail de l\'équipe. Nous avons utilisé Git pour le versionning.
        </p>
    HTML,
    'resultats' => <<<'HTML'
        <p>
            Nous avons réussi à créer un jeu jouable et amusant en seulement 36 heures, en respectant le thème imposé et en travaillant efficacement en équipe.
        </p>
    HTML,

    'preuves' => [
        ['fichier' => 'images/projets/party_on_the_deathfloor/capture1.png', 'legende' => 'Capture du jeu.'],
    ],

    // Proposition à relire et compléter avec tes propres exemples
    'competences' => [
        'realiser' => [
            'ac'            => [1],
            'justification' => 'Nous avons développé sous Godot un jeu jouable autour du thème imposé des clics, en seulement 36 heures.',
        ],
        'collaborer' => [
            'ac'            => [3],
            'justification' => 'À huit personnes, il a fallu bien communiquer et se répartir les tâches, avec Git pour mettre le travail en commun.',
        ],
    ],

    'contribution' => 'j\'ai contribué en tant que chef de projet et développeur, en organisant le travail de l\'équipe et en veillant à ce que le projet soit livré dans les délais et en développant les fonctionnalités principales.',   // à remplir si le jeu a été fait en équipe

    'apprentissages' => [
        'techniques' => 'J\'ai appris à utiliser Godot pour développer un jeu, ainsi qu\'à merge rapidement les modifications de mon équipe.',
        'humains'    => 'J\'ai appris à travailler en équipe et à communiquer efficacement avec mes collègues.',
    ],
];
