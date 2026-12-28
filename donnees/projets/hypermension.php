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
            hypermension est un prototype qui propose une expérience immersive en 3d dans un seul plan 2d.
            il est proposé sous la forme d'un jeu de puzzle où le joueur doit résoudre des énigmes pour
            progresser dans le jeu.

        </p>
        HTML,

    'methodes' => '',

    'resultats' => <<<'HTML'
        <p>
            les mécaniques du jeu sont basées sur les changements de plan (parallement ou perpendiculairement).
        </p>
        HTML,

    'preuves' => [
        ['fichier' => 'images/projets/hypermension/capture1.png', 'legende' => 'Capture du changement de plan.', 'pleine_largeur' => true],
    ],

    'competences' => ['Programmation', 'Design de jeu', 'UX/UI'],


    'apprentissages' => [
        'techniques' => 'Python et Pygame, conception de jeux interactifs, gestion de projet',
    ],
];
