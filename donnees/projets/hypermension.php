<?php
// Voir _modele.php pour l'explication de chaque champ.

return [
    'titre'  => 'Hypermension',
    'ordre'  => 2,
    'resume' => 'Jeu de puzzle en 3D dans un seul plan 2D, basé sur les changements de plan.',

    'type'          => 'personnel',   // 'academique', 'personnel', 'professionnel' ou 'evenement'
    'cadre'         => 'personnel',
    'statut'        => 'V1 terminée (V2 en cours)',
    'periode'       => '2023-2026',
    'duree'         => '3 ans',
    'taille_equipe' => "seul",
    'technos'       => ["Python", "Pygame",  'Git'],

    'vignette' => 'images/projets/hypermension/vignette.png',
    'liens'    => [
        ['texte' => 'Code source', 'url' => 'https://github.com/artieur262/Hypermension/tree/1.0'],
        // ['texte' => 'Télécharger', 'url' => 'https://artieur262.itch.io/hypermension'],
    ],

    'contexte' => <<<'HTML'
        <p>
            Hypermension est un prototype qui propose une expérience immersive en 3D dans un seul plan 2D.
            Il se présente sous la forme d'un jeu de puzzle où le joueur doit résoudre des énigmes pour
            progresser dans le jeu.

        </p>
        HTML,

    'methodes' => <<<'HTML'
        <p>
            J'ai utilisé Python et Pygame pour créer le jeu, et Git pour versionner le projet.
            J'ai utilisé une structure de données qui représente l'espace en 3D tout en n'affichant qu'un plan en 2D, et qui permet de passer d'une face à l'autre (xy, xz...).
        </p>
        HTML,

    'resultats' => <<<'HTML'
        <p>
            Les mécaniques du jeu sont basées sur les changements de plan (parallèlement ou perpendiculairement).
            J'ai beaucoup appris grâce à ce jeu, notamment sur le fonctionnement des jeux vidéo, mais aussi sur la conception et l'héritage.
        </p>
        HTML,

    'preuves' => [
        ['fichier' => 'images/projets/hypermension/capture1.png', 'legende' => 'Capture du changement de plan.', 'pleine_largeur' => true],
    ],

    // Savoir-faire (étiquettes) + compétences du BUT. Proposition à relire et compléter.
    'competences' => [
        'Programmation',
        'Design de jeu',
        'UX/UI',
        'realiser' => [
            'ac'            => [3],
            'justification' => 'Projet suivi seul pendant trois ans : versionné avec Git, avec une V1 terminée et une V2 en cours, ce qui m\'a obligé à garder un code organisé et maintenable.',
        ],
        'optimiser' => [
            'ac'            => [1],
            'justification' => 'Le niveau est un monde en 3D affiché sur un seul plan 2D : j\'ai dû choisir une structure de données qui représente l\'espace en 3D et permet de passer d\'une face à l\'autre (xy, xz...).',
        ],
    ],


    'apprentissages' => [
        'techniques' => 'Python et Pygame, conception de jeux interactifs, gestion de projet',
    ],
];
