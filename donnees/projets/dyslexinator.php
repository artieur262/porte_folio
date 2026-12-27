<?php
// Voir _modele.php pour l'explication de chaque champ.

return [
    'titre'  => 'Dyslexinator',
    'ordre'  => 2,
    'resume' => 'Simulateur de dyslexie interactif en C# avec MonoGame.',

    'type'          => 'personnel',   // à vérifier
    'cadre'         => '',
    'statut'        => 'En cours',
    'periode'       => '',
    'duree'         => '',
    'taille_equipe' => null,
    'role'          => '',
    'technos'       => ['C#', 'MonoGame'],

    'vignette' => 'images/projets/dyslexinator/vignette.png',
    'liens'    => [],

    'contexte' => <<<'HTML'
        <p>
            dyslexie est un projet qui a pour but de créer un simulateur de dyslexie.
            le projet vient juste de démarrer.
        </p>
        <p>
            l'objectif est de créer un simulateur qui permettra aux utilisateurs de comprendre les
            difficultés rencontrées par les personnes dyslexiques.
            le simulateur utilisera des techniques interactives pour reproduire les effets de la
            dyslexie sur la lecture et l'écriture, offrant ainsi une expérience immersive et éducative.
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
            une gestion de l'énergie, une possibilité de se concentrer sur certain mots...
        </p>
        HTML,

    'preuves' => [
        ['fichier' => 'images/projets/dyslexinator/capture1.png', 'legende' => 'Texte mélangé affiché par le simulateur.'],
    ],

    'competences' => [],

    'contribution' => '',

    'apprentissages' => [
        'techniques' => '',
        'humains'    => '',
    ],
];
