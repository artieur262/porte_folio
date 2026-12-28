<?php
// Voir _modele.php pour l'explication de chaque champ.

return [
    'titre'  => 'Dyslexinator',
    'ordre'  => 7,
    'resume' => 'Simulateur de dyslexie interactif en C# avec MonoGame.',

    'type'          => 'personnel',
    'cadre'         => 'personnel',
    'statut'        => 'En cours',
    'periode'       => 'debut 2027',
    'duree'         => 'inconnue',
    'taille_equipe' => 'seul',
    'technos'       => ['C#', 'MonoGame',  'Git'],

    'vignette' => 'images/projets/dyslexinator/vignette.png',
    'liens'    => [],

    'contexte' => <<<'HTML'
        <p>
            dyslexie est un projet qui a pour but de créer un simulateur de dyslexie.
            il permettra aux joueurs de comprendre les difficultés rencontrées par les personnes dyslexiques. 
            le projet vient juste de démarrer.
        </p>
        <p>
            l'objectif est de créer un simulateur qui permettra aux utilisateurs de comprendre les
            difficultés rencontrées par les personnes dyslexiques.
            le simulateur utilisera des techniques interactives pour reproduire les effets de la
            dyslexie sur la lecture et l'écriture, offrant ainsi une expérience immersive et éducative.
            il aura aussi un coté ludique et une évolution du niveau de difficulté justifiée par l'histoire du jeu.
        </p>
        HTML,

    'methodes' => <<<'HTML'
        <p>
            langage utilisé est le c# et avec monogame.
            J'utilise ce langage pour élagir mes compétences en programmation et avoir un langage que
            je métrise en plus
        </p>
        HTML,

    'resultats' => <<<'HTML'
        <p>
            elle aura des mécaniques variées comme la lecture de textes mélangés, des lettres inversées,
            une gestion de l'énergie, une possibilité de se concentrer sur certain mots en contre partie de l'énergie.
            plus 
        </p>
        HTML,

    'preuves' => [
        ['fichier' => 'images/projets/dyslexinator/capture1.png', 'legende' => 'Texte mélangé affiché par le simulateur.'],
    ],

    // Savoir-faire (étiquettes) + compétences du BUT. Proposition à relire et compléter.
    'competences' => [
        'Programmation', 'Design de jeu', 'UX/UI',
        'realiser' => [
            'ac'            => [1],
            'justification' => 'À partir de l\'objectif du projet, faire ressentir les difficultés de lecture, j\'ai défini les mécaniques à programmer en C# avec MonoGame : textes mélangés, lettres inversées, gestion de l\'énergie et concentration sur certains mots.',
        ],
        'optimiser' => [
            'ac'            => [4],
            'justification' => 'Le simulateur a un but de sensibilisation : faire comprendre aux joueurs les difficultés rencontrées par les personnes dyslexiques.',
        ],
    ],

    'apprentissages' => [
        'techniques' => 'c# et monogame, gestion de projet, conception de jeux interactifs',
    ],
];
