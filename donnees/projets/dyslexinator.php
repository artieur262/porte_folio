<?php
// Voir _modele.php pour l'explication de chaque champ.

return [
    'titre'  => 'Dyslexinator',
    'ordre'  => 4,
    'resume' => 'Simulateur de dyslexie interactif en C# avec MonoGame.',

    'type'          => 'personnel',
    'cabdre'         => 'personnel',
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

    'competences' => ['Programmation', 'Design de jeu', 'UX/UI'],

    'apprentissages' => [
        'techniques' => 'c# et monogame, gestion de projet, conception de jeux interactifs',
    ],
];
