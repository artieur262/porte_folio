<?php
// Voir _modele.php pour l'explication de chaque champ.

return [
    'titre'  => 'Dream of Melody',
    'ordre'  => 5,
    'resume' => 'Jeu réalisé pendant une game jam sur le thème de la musique.',

    'type'          => 'Événement',   // 'academique', 'personnel', 'professionnel' ou 'evenement'
    'cadre'         => 'Code Game jam 2025',   // nom de la jam (ex. Game Jam IUT 2025)
    'statut'        => 'Terminé',
    'periode'       => '2025',
    'duree'         => '36 heures',     // ex. 48 h
    'taille_equipe' => '6 personnes',
    'technos'       => ['Godot', 'Git'],

    'vignette' => 'images/projets/dream_of_melody/vignette.png',
    'liens'    => [
        ['texte' => 'Jouer sur itch.io', 'url' => 'https://flosiba.itch.io/dream-of-melody'],
    ],

    'contexte'  => <<<'HTML'
        <p>
            Le thème était « mélodie à l'infini » : nous avions 36 heures et une équipe de 6 personnes pour réaliser le jeu.
        </p>
    HTML,
    'methodes'  => <<<'HTML'
        <p>
            Nous avons utilisé une division du travail pour répartir les tâches. Chaque membre de l'équipe avait un rôle clair : programmation, design, graphisme.
        </p>
    HTML,
    'resultats' => <<<'HTML'
        <p>
            Le jeu est terminé et en partie fonctionnel. J'ai découvert Godot et les game jams, et j'ai appris à travailler en équipe dans des délais très courts.
        </p>
    HTML,

    'preuves' => [
        ['fichier' => 'images/projets/dream_of_melody/capture1.png', 'legende' => 'Capture du jeu.'],
        ['fichier' => 'images/projets/dream_of_melody/capture2.png', 'legende' => 'Capture du menu principal.', 'pleine_largeur' => true],
    ],

    // Savoir-faire (étiquettes) + compétences du BUT. Proposition à relire et compléter.
    'competences' => [
        'Programmation',
        'Design de jeu',
        'UX/UI',
        'Graphisme',
        'Collaboration en équipe',
        'realiser' => [
            'ac'            => [1, 2],
            'justification' => 'Nous avons créé sous Godot un jeu complet sur le thème imposé de la musique en 36 heures, en soignant les menus et la prise en main du joueur (UX/UI).',
        ],
        'collaborer' => [
            'ac'            => [3],
            'justification' => 'Nous étions six : il a fallu se répartir le code, le graphisme et le design, et utiliser Git pour travailler ensemble.',
        ],
    ],

    'contribution' => '',   // à remplir si le jeu a été fait en équipe

    'apprentissages' => [
        'techniques' => '',
        'humains'    => '',
    ],
];
