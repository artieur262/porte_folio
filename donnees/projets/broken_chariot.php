<?php
// Voir _modele.php pour l'explication de chaque champ.

return [
    'titre'  => 'Broken Chariot',
    'ordre'  => 3,
    'resume' => 'Jeu réalisé pendant une game jam avec plusieurs thèmes imposés aléatoirement.',

    'type'          => 'Événement',   // 'academique', 'personnel', 'professionnel' ou 'evenement'
    'cadre'         => 'Cazy Game jam 2026',   // nom de la jam (ex. Game Jam IUT 2025)
    'statut'        => 'Terminé',
    'periode'       => '2026',
    'duree'         => '48 heures',     // ex. 48 h
    'taille_equipe' => '5 personnes',
    'technos'       => ['Godot', 'Git'],

    'vignette' => 'images/projets/broken_chariot/vignette.png',
    'liens'    => [
        ['texte' => 'Jouer sur itch.io', 'url' => 'https://tachubletran.itch.io/broken-chariot'],
    ],

    'contexte'  => <<<'HTML'
        <p>
            Nous devions créer un jeu en 48 heures à partir de trois thèmes imposés aléatoirement : outils, véhicules et fantasy.
        </p>
    HTML,
    'methodes'  => <<<'HTML'
        <p>
            Nous avons divisé le travail en trois pôles (code, design et son), chacun dirigé par un sous-chef spécialisé. Nous avons utilisé un tableau Kanban pour organiser notre travail et Git pour le versionnage.
        </p>
    HTML,
    'resultats' => <<<'HTML'
        <p>
            La répartition des responsabilités nous a permis de travailler efficacement et de rendre un projet abouti, terminé dans les temps impartis.
        </p>
    HTML,
    'preuves' => [
        ['fichier' => 'images/projets/broken_chariot/capture1.png', 'legende' => 'Capture du jeu.'],
    ],

    // Proposition à relire et compléter avec tes propres exemples
    'competences' => [
        'realiser' => [
            'ac'            => [1],
            'justification' => 'J\'ai programmé le jeu et conçu ses niveaux sous Godot en respectant les trois thèmes imposés (outils, véhicules, fantasy) et la limite de 48 heures.',
        ],
        'conduire' => [
            'ac'            => [4],
            'justification' => 'Nous avons organisé le travail avec un tableau Kanban et un sous-chef par pôle (code, design, son), ce qui nous a permis de suivre l\'avancement et de finir dans les temps.',
        ],
        'collaborer' => [
            'ac'            => [3],
            'justification' => 'À cinq, chacun avait un rôle clair : je m\'occupais de la programmation et du level design, en lien avec les pôles design et son.',
        ],
    ],

    'contribution' => 'Je me suis chargé de la programmation et du level design du jeu.',   // à remplir si le jeu a été fait en équipe

    'apprentissages' => [
        'techniques' => '',
        'humains'    => 'j\'ai appris qu',
    ],
];
