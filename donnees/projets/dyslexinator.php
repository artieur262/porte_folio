<?php
// Voir _modele.php pour l'explication de chaque champ.

return [
    'titre'  => 'Dyslexinator',
    'ordre'  => 7,
    'resume' => 'Simulateur de dyslexie interactif en C# avec MonoGame.',

    'type'          => 'personnel',
    'cadre'         => 'personnel',
    'statut'        => 'En cours',
    'periode'       => 'Début 2027',
    'duree'         => 'Inconnue',
    'taille_equipe' => 'seul',
    'technos'       => ['C#', 'MonoGame',  'Git'],

    'vignette' => 'images/projets/dyslexinator/vignette.png',
    'liens'    => [],

    'contexte' => <<<'HTML'
        <p>
            Dyslexinator est un projet qui a pour but de créer un simulateur de dyslexie.
            Il permettra aux joueurs de comprendre les difficultés rencontrées par les personnes dyslexiques.
            Le projet vient juste de démarrer.
        </p>
        <p>
            Le simulateur utilisera des techniques interactives pour reproduire les effets de la
            dyslexie sur la lecture et l'écriture, offrant ainsi une expérience immersive et éducative.
            Il aura aussi un côté ludique, avec un niveau de difficulté qui évolue au fil de l'histoire du jeu.
        </p>
        HTML,

    'methodes' => <<<'HTML'
        <p>
            Le projet est développé en C# avec MonoGame.
            J'ai choisi ce langage pour élargir mes compétences en programmation et maîtriser
            un langage de plus.
        </p>
        HTML,

    'resultats' => <<<'HTML'
        <p>
            Le jeu aura des mécaniques variées : lecture de textes mélangés, lettres inversées,
            gestion de l'énergie, et possibilité de se concentrer sur certains mots en contrepartie de cette énergie.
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
        'techniques' => 'C# et MonoGame, gestion de projet, conception de jeux interactifs.',
    ],
];
