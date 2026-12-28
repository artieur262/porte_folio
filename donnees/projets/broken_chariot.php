<?php
// Voir _modele.php pour l'explication de chaque champ.

return [
    'titre'  => 'Broken Chariot',
    'ordre'  => 3,
    'resume' => 'Jeu réalisé pendant une game jam.',

    'type'          => 'Événement',   // à préciser : 'academique', 'personnel' ou 'professionnel'
    'cadre'         => 'Game jam',   // nom de la jam (ex. Game Jam IUT 2025)
    'statut'        => 'Terminé',
    'periode'       => '',
    'duree'         => '',     // ex. 48 h
    'taille_equipe' => null,
    'technos'       => [],

    'vignette' => 'images/projets/broken_chariot/vignette.png',
    'liens'    => [
        ['texte' => 'Jouer sur itch.io', 'url' => 'https://tachubletran.itch.io/broken-chariot'],
    ],

    'contexte'  => '',   // thème imposé, contraintes, durée de la jam...
    'methodes'  => '',
    'resultats' => '',

    'preuves' => [
        ['fichier' => 'images/projets/broken_chariot/capture1.png', 'legende' => 'Capture du jeu.'],
    ],

    'competences' => [],

    'contribution' => '',   // à remplir si le jeu a été fait en équipe

    'apprentissages' => [
        'techniques' => '',
        'humains'    => '',
    ],
];
